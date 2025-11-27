<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Infrastructure;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * 通知驗證器。
 *
 * 用於驗證綠界回傳的付款通知。
 */
class NotifyVerifier
{
    /**
     * CheckMac 編碼器。
     */
    private readonly CheckMacEncoder $encoder;

    /**
     * 建立驗證器。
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
        $this->encoder = new CheckMacEncoder($hashKey, $hashIV, $encryptType);
    }

    /**
     * 驗證通知資料。
     *
     * @param array<string, mixed> $data 通知資料
     * @return bool
     */
    public function verify(array $data): bool
    {
        return $this->encoder->verifyResponse($data);
    }

    /**
     * 驗證並拋出例外。
     *
     * @param array<string, mixed> $data 通知資料
     * @return array<string, mixed> 已驗證的資料
     * @throws PaymentException 當驗證失敗時
     */
    public function verifyOrFail(array $data): array
    {
        return $this->encoder->verifyOrFail($data);
    }

    /**
     * 檢查付款是否成功。
     *
     * @param array<string, mixed> $data 通知資料
     * @return bool
     */
    public function isPaymentSuccess(array $data): bool
    {
        // RtnCode = 1 表示付款成功
        return isset($data['RtnCode']) && (string) $data['RtnCode'] === '1';
    }

    /**
     * 取得回傳代碼。
     *
     * @param array<string, mixed> $data 通知資料
     * @return string
     */
    public function getRtnCode(array $data): string
    {
        return (string) ($data['RtnCode'] ?? '');
    }

    /**
     * 取得回傳訊息。
     *
     * @param array<string, mixed> $data 通知資料
     * @return string
     */
    public function getRtnMsg(array $data): string
    {
        return (string) ($data['RtnMsg'] ?? '');
    }

    /**
     * 取得特店交易編號。
     *
     * @param array<string, mixed> $data 通知資料
     * @return string
     */
    public function getMerchantTradeNo(array $data): string
    {
        return (string) ($data['MerchantTradeNo'] ?? '');
    }

    /**
     * 取得綠界交易編號。
     *
     * @param array<string, mixed> $data 通知資料
     * @return string
     */
    public function getTradeNo(array $data): string
    {
        return (string) ($data['TradeNo'] ?? '');
    }

    /**
     * 取得交易金額。
     *
     * @param array<string, mixed> $data 通知資料
     * @return int
     */
    public function getTradeAmt(array $data): int
    {
        return (int) ($data['TradeAmt'] ?? 0);
    }

    /**
     * 取得付款方式。
     *
     * @param array<string, mixed> $data 通知資料
     * @return string
     */
    public function getPaymentType(array $data): string
    {
        return (string) ($data['PaymentType'] ?? '');
    }

    /**
     * 產生回應給綠界的成功訊息。
     *
     * @return string
     */
    public function getSuccessResponse(): string
    {
        return '1|OK';
    }

    /**
     * 從資料中取得指定欄位的值。
     *
     * @param array<string, mixed> $data 通知資料
     * @param string $key 欄位名稱
     * @param mixed $default 預設值
     * @return mixed
     */
    public function getValue(array $data, string $key, mixed $default = null): mixed
    {
        return $data[$key] ?? $default;
    }

    /**
     * 建立驗證器實例。
     *
     * @param string $hashKey HashKey
     * @param string $hashIV HashIV
     * @param EncryptType $encryptType 加密類型
     * @return static
     */
    public static function create(
        string $hashKey,
        string $hashIV,
        EncryptType $encryptType = EncryptType::SHA256
    ): static {
        return new static($hashKey, $hashIV, $encryptType);
    }
}
