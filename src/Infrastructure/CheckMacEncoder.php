<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Infrastructure;

use CarlLee\EcPay\Core\Contracts\PayloadEncoderInterface;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * CheckMacValue 編碼器。
 *
 * 負責計算與驗證綠界金流 API 的 CheckMacValue。
 */
class CheckMacEncoder implements PayloadEncoderInterface
{
    /**
     * HashKey。
     */
    private readonly string $hashKey;

    /**
     * HashIV。
     */
    private readonly string $hashIV;

    /**
     * 加密類型。
     */
    private readonly EncryptType $encryptType;

    /**
     * 建立編碼器。
     *
     * @param string $hashKey HashKey
     * @param string $hashIV HashIV
     * @param EncryptType $encryptType 加密類型
     */
    public function __construct(
        string $hashKey,
        string $hashIV,
        EncryptType $encryptType = EncryptType::SHA256
    ) {
        $this->hashKey = $hashKey;
        $this->hashIV = $hashIV;
        $this->encryptType = $encryptType;
    }

    /**
     * 從 HashKey/HashIV 建立編碼器。
     *
     * @param string $hashKey HashKey
     * @param string $hashIV HashIV
     * @param int $encryptType 加密類型（0=MD5, 1=SHA256）
     * @return static
     */
    public static function create(string $hashKey, string $hashIV, int $encryptType = 1): static
    {
        return new static(
            $hashKey,
            $hashIV,
            EncryptType::from($encryptType)
        );
    }

    /**
     * 將內容加上 CheckMacValue。
     *
     * @param array<string, mixed> $payload 原始資料
     * @return array<string, mixed> 加上 CheckMacValue 的資料
     */
    public function encodePayload(array $payload): array
    {
        // 移除既有的 CheckMacValue
        unset($payload['CheckMacValue']);

        // 計算 CheckMacValue
        $payload['CheckMacValue'] = $this->generateCheckMacValue($payload);

        return $payload;
    }

    /**
     * 驗證回傳資料的 CheckMacValue。
     *
     * @param array<string, mixed> $responseData 回傳資料
     * @return bool
     */
    public function verifyResponse(array $responseData): bool
    {
        if (!isset($responseData['CheckMacValue'])) {
            return false;
        }

        $receivedCheckMac = $responseData['CheckMacValue'];
        unset($responseData['CheckMacValue']);

        $calculatedCheckMac = $this->generateCheckMacValue($responseData);

        return strtoupper($receivedCheckMac) === strtoupper($calculatedCheckMac);
    }

    /**
     * 驗證並拋出例外。
     *
     * @param array<string, mixed> $responseData 回傳資料
     * @return array<string, mixed> 已驗證的資料
     * @throws PaymentException 當驗證失敗時
     */
    public function verifyOrFail(array $responseData): array
    {
        if (!$this->verifyResponse($responseData)) {
            throw PaymentException::checkMacValueFailed();
        }

        return $responseData;
    }

    /**
     * 產生 CheckMacValue。
     *
     * @param array<string, mixed> $data 資料
     * @return string
     */
    public function generateCheckMacValue(array $data): string
    {
        // 1. 依照參數名稱字母排序（A-Z）
        ksort($data, SORT_STRING | SORT_FLAG_CASE);

        // 2. 組成查詢字串
        $queryString = urldecode(http_build_query($data));

        // 3. 加上 HashKey 和 HashIV
        $raw = "HashKey={$this->hashKey}&{$queryString}&HashIV={$this->hashIV}";

        // 4. URL encode 並轉小寫
        $encoded = strtolower(urlencode($raw));

        // 5. 處理 .NET 相容的 URL encode 差異
        $encoded = $this->dotNetUrlEncode($encoded);

        // 6. 計算雜湊值
        return $this->hash($encoded);
    }

    /**
     * 計算雜湊值。
     *
     * @param string $data 資料
     * @return string 大寫的雜湊值
     */
    private function hash(string $data): string
    {
        $algorithm = match ($this->encryptType) {
            EncryptType::MD5 => 'md5',
            EncryptType::SHA256 => 'sha256',
        };

        return strtoupper(hash($algorithm, $data));
    }

    /**
     * 處理與 .NET 相容的 URL encode。
     *
     * PHP 與 .NET 的 URL encode 結果有些許差異，需要做轉換。
     *
     * @param string $string 已 URL encode 的字串
     * @return string
     */
    private function dotNetUrlEncode(string $string): string
    {
        // 這些字元在 .NET 的 urlencode 結果與 PHP 不同
        $search = [
            '%2d', // -
            '%5f', // _
            '%2e', // .
            '%21', // !
            '%2a', // *
            '%28', // (
            '%29', // )
            '%20', // space
        ];

        $replace = [
            '-',
            '_',
            '.',
            '!',
            '*',
            '(',
            ')',
            '+',
        ];

        return str_replace($search, $replace, $string);
    }

    /**
     * 解碼 Payload（金流 API 不需要解碼，但為了符合介面）。
     *
     * @param string $encryptedData 加密資料
     * @return array<string, mixed>
     */
    public function decodeData(string $encryptedData): array
    {
        // 金流 API 不使用 AES 加密，此方法僅為符合介面
        // 回傳資料已是明文，直接解析 URL 編碼的資料
        parse_str($encryptedData, $result);

        return $result;
    }
}
