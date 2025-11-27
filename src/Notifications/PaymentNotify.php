<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Notifications;

use CarlLee\EcPayPayment\Contracts\NotifyHandlerInterface;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * 付款結果通知處理。
 *
 * 用於處理綠界回傳的付款結果通知（ReturnURL）。
 */
class PaymentNotify implements NotifyHandlerInterface
{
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
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @inheritDoc
     */
    public function isSuccess(): bool
    {
        return $this->getRtnCode() === '1';
    }

    /**
     * @inheritDoc
     */
    public function getRtnCode(): string
    {
        return (string) ($this->data['RtnCode'] ?? '');
    }

    /**
     * @inheritDoc
     */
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
     * 取得付款時間。
     *
     * @return string
     */
    public function getPaymentDate(): string
    {
        return (string) ($this->data['PaymentDate'] ?? '');
    }

    /**
     * 取得交易手續費。
     *
     * @return int
     */
    public function getPaymentTypeChargeFee(): int
    {
        return (int) ($this->data['PaymentTypeChargeFee'] ?? 0);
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
     * 取得模擬付款標記。
     *
     * @return bool
     */
    public function isSimulatePaid(): bool
    {
        return ((string) ($this->data['SimulatePaid'] ?? '0')) === '1';
    }

    /**
     * 取得自訂欄位值。
     *
     * @param int $index 欄位索引（1-4）
     * @return string
     */
    public function getCustomField(int $index): string
    {
        return (string) ($this->data["CustomField{$index}"] ?? '');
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
