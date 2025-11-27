<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Notifications;

use CarlLee\EcPayPayment\Contracts\NotifyHandlerInterface;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * 無卡分期申請結果通知處理（BNPL - Buy Now Pay Later）。
 *
 * 用於處理無卡分期申請完成後的通知（BNPLPaymentInfoURL）。
 *
 * 注意：PaymentInfoURL 為已收到無卡分期申請通知，不代表已付款成功，
 * 付款結果請依 ReturnURL 付款結果通知為主。
 *
 * @see https://developers.ecpay.com.tw/?p=37517
 */
class BnplNotify implements NotifyHandlerInterface
{
    /**
     * 申請已核准代碼。
     */
    private const string APPROVED_CODE = '1';

    /**
     * 申請中代碼。
     */
    private const string PENDING_CODE = '2';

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
     * 檢查申請是否成功（已核准）。
     *
     * 注意：此方法只檢查申請是否已核准，不代表已付款成功。
     *
     * @inheritDoc
     */
    #[\Override]
    public function isSuccess(): bool
    {
        return $this->isApproved();
    }

    /**
     * 檢查申請是否已核准。
     *
     * @return bool
     */
    public function isApproved(): bool
    {
        return $this->getRtnCode() === self::APPROVED_CODE;
    }

    /**
     * 檢查申請是否處理中。
     *
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->getRtnCode() === self::PENDING_CODE;
    }

    /**
     * 檢查申請是否失敗。
     *
     * @return bool
     */
    public function isFailed(): bool
    {
        return !$this->isApproved() && !$this->isPending();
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
     * 取得特店編號。
     *
     * @return string
     */
    public function getMerchantID(): string
    {
        return (string) ($this->data['MerchantID'] ?? '');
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
     * 取得特店旗下店舖代號。
     *
     * @return string
     */
    public function getStoreID(): string
    {
        return (string) ($this->data['StoreID'] ?? '');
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

    // BNPL 專用欄位

    /**
     * 取得無卡分期申請交易編號。
     *
     * @return string
     */
    public function getBNPLTradeNo(): string
    {
        return (string) ($this->data['BNPLTradeNo'] ?? '');
    }

    /**
     * 取得無卡分期分期期數。
     *
     * @return int
     */
    public function getBNPLInstallment(): int
    {
        return (int) ($this->data['BNPLInstallment'] ?? 0);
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
