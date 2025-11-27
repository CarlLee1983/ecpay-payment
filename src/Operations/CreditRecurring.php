<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;
use CarlLee\EcPayPayment\Parameter\PeriodType;

/**
 * 信用卡定期定額付款。
 */
class CreditRecurring extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::CREDIT;

    /**
     * 最大執行次數。
     */
    private const MAX_EXEC_TIMES = 999;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::CREDIT->value;
        $this->content['PeriodAmount'] = 0;
        $this->content['PeriodType'] = '';
        $this->content['Frequency'] = 0;
        $this->content['ExecTimes'] = 0;
        $this->content['PeriodReturnURL'] = '';
    }

    /**
     * 設定每次授權金額。
     *
     * @param int $amount 金額
     * @return static
     */
    public function setPeriodAmount(int $amount): static
    {
        if ($amount <= 0) {
            throw PaymentException::invalid('PeriodAmount', '金額必須大於 0');
        }

        $this->content['PeriodAmount'] = $amount;

        return $this;
    }

    /**
     * 設定週期種類。
     *
     * @param PeriodType $type 週期種類
     * @return static
     */
    public function setPeriodType(PeriodType $type): static
    {
        $this->content['PeriodType'] = $type->value;

        return $this;
    }

    /**
     * 設定執行頻率。
     *
     * @param int $frequency 頻率
     * @return static
     */
    public function setFrequency(int $frequency): static
    {
        if ($frequency <= 0) {
            throw PaymentException::invalid('Frequency', '頻率必須大於 0');
        }

        $this->content['Frequency'] = $frequency;

        return $this;
    }

    /**
     * 設定執行次數。
     *
     * @param int $times 次數
     * @return static
     */
    public function setExecTimes(int $times): static
    {
        if ($times <= 0 || $times > self::MAX_EXEC_TIMES) {
            throw PaymentException::invalid('ExecTimes', '次數必須介於 1 至 999 之間');
        }

        $this->content['ExecTimes'] = $times;

        return $this;
    }

    /**
     * 設定定期定額付款結果通知網址。
     *
     * @param string $url 通知網址
     * @return static
     */
    public function setPeriodReturnURL(string $url): static
    {
        $this->content['PeriodReturnURL'] = $url;

        return $this;
    }

    /**
     * 快速設定每月扣款。
     *
     * @param int $amount 每月金額
     * @param int $months 總月數
     * @return static
     */
    public function monthly(int $amount, int $months): static
    {
        return $this
            ->setPeriodAmount($amount)
            ->setPeriodType(PeriodType::MONTH)
            ->setFrequency(1)
            ->setExecTimes($months);
    }

    /**
     * 快速設定每年扣款。
     *
     * @param int $amount 每年金額
     * @param int $years 總年數
     * @return static
     */
    public function yearly(int $amount, int $years): static
    {
        return $this
            ->setPeriodAmount($amount)
            ->setPeriodType(PeriodType::YEAR)
            ->setFrequency(1)
            ->setExecTimes($years);
    }

    /**
     * 快速設定每日扣款。
     *
     * @param int $amount 每日金額
     * @param int $days 總天數
     * @return static
     */
    public function daily(int $amount, int $days): static
    {
        return $this
            ->setPeriodAmount($amount)
            ->setPeriodType(PeriodType::DAY)
            ->setFrequency(1)
            ->setExecTimes($days);
    }

    /**
     * @inheritDoc
     */
    protected function validation(): void
    {
        $this->validatorBaseParam();

        if (empty($this->content['PeriodAmount']) || $this->content['PeriodAmount'] <= 0) {
            throw PaymentException::required('PeriodAmount');
        }

        if (empty($this->content['PeriodType'])) {
            throw PaymentException::required('PeriodType');
        }

        if (empty($this->content['Frequency']) || $this->content['Frequency'] <= 0) {
            throw PaymentException::required('Frequency');
        }

        if (empty($this->content['ExecTimes']) || $this->content['ExecTimes'] <= 0) {
            throw PaymentException::required('ExecTimes');
        }

        // 驗證週期與頻率的合理性
        $this->validatePeriodFrequency();
    }

    /**
     * 驗證週期與頻率。
     *
     * @throws PaymentException 當設定不合理時
     */
    private function validatePeriodFrequency(): void
    {
        $type = $this->content['PeriodType'];
        $frequency = $this->content['Frequency'];

        $maxFrequency = match ($type) {
            PeriodType::DAY->value => 365,
            PeriodType::MONTH->value => 12,
            PeriodType::YEAR->value => 1,
            default => 0,
        };

        if ($frequency > $maxFrequency) {
            throw PaymentException::invalid(
                'Frequency',
                sprintf('週期為 %s 時，頻率不得超過 %d', $type, $maxFrequency)
            );
        }
    }
}
