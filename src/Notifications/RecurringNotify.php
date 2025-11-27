<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Notifications;

use CarlLee\EcPayPayment\Contracts\NotifyHandlerInterface;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * 定期定額付款結果通知處理。
 *
 * 用於處理定期定額每次扣款的通知。
 */
class RecurringNotify implements NotifyHandlerInterface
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
     * @inheritDoc
     */
    #[\Override]
    public function isSuccess(): bool
    {
        return $this->getRtnCode() === '1';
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
     * 取得本次扣款金額。
     *
     * @return int
     */
    public function getPeriodAmount(): int
    {
        return (int) ($this->data['PeriodAmount'] ?? 0);
    }

    /**
     * 取得週期種類。
     *
     * @return string
     */
    public function getPeriodType(): string
    {
        return (string) ($this->data['PeriodType'] ?? '');
    }

    /**
     * 取得執行頻率。
     *
     * @return int
     */
    public function getFrequency(): int
    {
        return (int) ($this->data['Frequency'] ?? 0);
    }

    /**
     * 取得執行次數。
     *
     * @return int
     */
    public function getExecTimes(): int
    {
        return (int) ($this->data['ExecTimes'] ?? 0);
    }

    /**
     * 取得本次執行次序。
     *
     * @return int
     */
    public function getTotalSuccessTimes(): int
    {
        return (int) ($this->data['TotalSuccessTimes'] ?? 0);
    }

    /**
     * 取得下次執行日期。
     *
     * @return string
     */
    public function getNextExecDate(): string
    {
        return (string) ($this->data['ExecLog'] ?? '');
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
     * 取得本次授權金額。
     *
     * @return int
     */
    public function getAmount(): int
    {
        return (int) ($this->data['Amount'] ?? 0);
    }

    /**
     * 取得授權交易單號。
     *
     * @return int
     */
    public function getGwsr(): int
    {
        return (int) ($this->data['Gwsr'] ?? 0);
    }

    /**
     * 取得處理時間。
     *
     * @return string 格式 yyyy/MM/dd HH:mm:ss
     */
    public function getProcessDate(): string
    {
        return (string) ($this->data['ProcessDate'] ?? '');
    }

    /**
     * 取得授權碼。
     *
     * @return string
     */
    public function getAuthCode(): string
    {
        return (string) ($this->data['AuthCode'] ?? '');
    }

    /**
     * 取得初次授權金額。
     *
     * @return int
     */
    public function getFirstAuthAmount(): int
    {
        return (int) ($this->data['FirstAuthAmount'] ?? 0);
    }

    /**
     * 是否為模擬付款。
     *
     * 當交易為模擬付款時，此值為 true。
     * 模擬付款並非消費者實際付款，綠界不會撥款給廠商。
     *
     * @return bool
     */
    public function isSimulatePaid(): bool
    {
        return ($this->data['SimulatePaid'] ?? '0') === '1';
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

    /**
     * 是否為第一期付款。
     *
     * @return bool
     */
    public function isFirstPayment(): bool
    {
        return $this->getTotalSuccessTimes() === 1;
    }

    /**
     * 是否為最後一期付款。
     *
     * @return bool
     */
    public function isLastPayment(): bool
    {
        $execTimes = $this->getExecTimes();
        $totalSuccessTimes = $this->getTotalSuccessTimes();

        return $execTimes > 0 && $totalSuccessTimes >= $execTimes;
    }

    /**
     * 取得剩餘期數。
     *
     * @return int
     */
    public function getRemainingTimes(): int
    {
        return max(0, $this->getExecTimes() - $this->getTotalSuccessTimes());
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
