<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Notifications;

use CarlLee\EcPayPayment\Contracts\NotifyHandlerInterface;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * ATM/CVS/BARCODE 取號結果通知處理。
 *
 * 用於處理 ATM/CVS/BARCODE 取號完成後的通知（PaymentInfoURL）。
 *
 * @see https://developers.ecpay.com.tw/?p=2881
 */
class AtmNotify implements NotifyHandlerInterface
{
    /**
     * ATM 取號成功代碼。
     */
    private const string ATM_SUCCESS_CODE = '2';

    /**
     * CVS/BARCODE 取號成功代碼。
     */
    private const string CVS_BARCODE_SUCCESS_CODE = '10100073';

    /**
     * CheckMac 編碼器。
     */
    private readonly CheckMacEncoder $encoder;

    /**
     * 通知資料。
     *
     * @var array<string, mixed>
     */
    private array $data = [];

    /**
     * 是否已驗證。
     */
    private bool $verified = false;

    /**
     * 建立通知處理器。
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
     * @inheritDoc
     */
    #[\Override]
    public function verify(array $data): bool
    {
        $this->data = $data;
        $this->verified = $this->encoder->verifyResponse($data);

        return $this->verified;
    }

    /**
     * 驗證並拋出例外。
     *
     * @param array<string, mixed> $data 通知資料
     * @return static
     * @throws PaymentException 當驗證失敗時
     */
    public function verifyOrFail(array $data): static
    {
        if (!$this->verify($data)) {
            throw PaymentException::checkMacValueFailed();
        }

        return $this;
    }

    /**
     * @inheritDoc
     */
    #[\Override]
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * 檢查取號是否成功。
     *
     * 根據付款方式判斷：
     * - ATM：RtnCode = 2 為取號成功
     * - CVS/BARCODE：RtnCode = 10100073 為取號成功
     *
     * @inheritDoc
     */
    #[\Override]
    public function isSuccess(): bool
    {
        $rtnCode = $this->getRtnCode();
        $paymentType = $this->getPaymentType();

        // ATM 付款方式
        if (str_starts_with($paymentType, 'ATM')) {
            return $rtnCode === self::ATM_SUCCESS_CODE;
        }

        // CVS/BARCODE 付款方式
        return $rtnCode === self::CVS_BARCODE_SUCCESS_CODE;
    }

    /**
     * 檢查 ATM 取號是否成功。
     *
     * @return bool
     */
    public function isAtmSuccess(): bool
    {
        return $this->getRtnCode() === self::ATM_SUCCESS_CODE;
    }

    /**
     * 檢查 CVS/BARCODE 取號是否成功。
     *
     * @return bool
     */
    public function isCvsOrBarcodeSuccess(): bool
    {
        return $this->getRtnCode() === self::CVS_BARCODE_SUCCESS_CODE;
    }

    /**
     * @inheritDoc
     */
    #[\Override]
    public function getRtnCode(): string
    {
        return (string) ($this->data['RtnCode'] ?? '');
    }

    /**
     * @inheritDoc
     */
    #[\Override]
    public function getRtnMsg(): string
    {
        return (string) ($this->data['RtnMsg'] ?? '');
    }

    /**
     * 取得特店交易編號。
     *
     * @return string
     */
    public function getMerchantTradeNo(): string
    {
        return (string) ($this->data['MerchantTradeNo'] ?? '');
    }

    /**
     * 取得綠界交易編號。
     *
     * @return string
     */
    public function getTradeNo(): string
    {
        return (string) ($this->data['TradeNo'] ?? '');
    }

    /**
     * 取得交易金額。
     *
     * @return int
     */
    public function getTradeAmt(): int
    {
        return (int) ($this->data['TradeAmt'] ?? 0);
    }

    /**
     * 取得付款方式。
     *
     * @return string
     */
    public function getPaymentType(): string
    {
        return (string) ($this->data['PaymentType'] ?? '');
    }

    /**
     * 取得特店編號。
     *
     * @return string
     */
    public function getMerchantID(): string
    {
        return (string) ($this->data['MerchantID'] ?? '');
    }

    /**
     * 取得特店旗下店舖代號。
     *
     * @return string
     */
    public function getStoreID(): string
    {
        return (string) ($this->data['StoreID'] ?? '');
    }

    /**
     * 取得訂單成立時間。
     *
     * @return string 格式為 yyyy/MM/dd HH:mm:ss
     */
    public function getTradeDate(): string
    {
        return (string) ($this->data['TradeDate'] ?? '');
    }

    /**
     * 取得自訂欄位。
     *
     * @param int $index 欄位索引（1-4）
     * @return string
     */
    public function getCustomField(int $index): string
    {
        if ($index < 1 || $index > 4) {
            return '';
        }

        return (string) ($this->data["CustomField{$index}"] ?? '');
    }

    // ATM 專用欄位

    /**
     * 取得銀行代碼。
     *
     * @return string
     */
    public function getBankCode(): string
    {
        return (string) ($this->data['BankCode'] ?? '');
    }

    /**
     * 取得虛擬帳號。
     *
     * @return string
     */
    public function getvAccount(): string
    {
        return (string) ($this->data['vAccount'] ?? '');
    }

    /**
     * 取得繳費期限。
     *
     * @return string
     */
    public function getExpireDate(): string
    {
        return (string) ($this->data['ExpireDate'] ?? '');
    }

    // CVS/BARCODE 專用欄位

    /**
     * 取得超商繳費代碼。
     *
     * @return string
     */
    public function getPaymentNo(): string
    {
        return (string) ($this->data['PaymentNo'] ?? '');
    }

    /**
     * 取得條碼第一段。
     *
     * @return string
     */
    public function getBarcode1(): string
    {
        return (string) ($this->data['Barcode1'] ?? '');
    }

    /**
     * 取得條碼第二段。
     *
     * @return string
     */
    public function getBarcode2(): string
    {
        return (string) ($this->data['Barcode2'] ?? '');
    }

    /**
     * 取得條碼第三段。
     *
     * @return string
     */
    public function getBarcode3(): string
    {
        return (string) ($this->data['Barcode3'] ?? '');
    }

    /**
     * 是否已驗證。
     *
     * @return bool
     */
    public function isVerified(): bool
    {
        return $this->verified;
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
}
