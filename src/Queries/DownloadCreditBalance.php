<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Queries;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 下載信用卡撥款對帳檔。
 */
class DownloadCreditBalance extends Content
{
    /**
     * API 請求路徑。
     */
    protected string $requestPath = '/CreditDetail/FundingReconDetail';

    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::CREDIT;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        $this->content = [
            'MerchantID' => $this->merchantID,
            'PayDateType' => 'close',
            'StartDate' => '',
            'EndDate' => '',
        ];
    }

    /**
     * 設定查詢日期類型。
     *
     * @param string $type fund=撥款日, close=關帳日, enter=請款日, allocate=帳戶撥款日
     * @return static
     */
    public function setPayDateType(string $type): static
    {
        $validTypes = ['fund', 'close', 'enter', 'allocate'];

        if (!in_array($type, $validTypes)) {
            throw PaymentException::invalid('PayDateType', '必須為 fund, close, enter 或 allocate');
        }

        $this->content['PayDateType'] = $type;

        return $this;
    }

    /**
     * 設定查詢開始日期。
     *
     * @param \DateTimeInterface|string $date 日期
     * @return static
     */
    public function setStartDate(\DateTimeInterface|string $date): static
    {
        if ($date instanceof \DateTimeInterface) {
            $date = $date->format('Y-m-d');
        }

        $this->content['StartDate'] = $date;

        return $this;
    }

    /**
     * 設定查詢結束日期。
     *
     * @param \DateTimeInterface|string $date 日期
     * @return static
     */
    public function setEndDate(\DateTimeInterface|string $date): static
    {
        if ($date instanceof \DateTimeInterface) {
            $date = $date->format('Y-m-d');
        }

        $this->content['EndDate'] = $date;

        return $this;
    }

    /**
     * 使用撥款日查詢。
     *
     * @return static
     */
    public function byFundDate(): static
    {
        return $this->setPayDateType('fund');
    }

    /**
     * 使用關帳日查詢。
     *
     * @return static
     */
    public function byCloseDate(): static
    {
        return $this->setPayDateType('close');
    }

    /**
     * 使用請款日查詢。
     *
     * @return static
     */
    public function byEnterDate(): static
    {
        return $this->setPayDateType('enter');
    }

    /**
     * 使用帳戶撥款日查詢。
     *
     * @return static
     */
    public function byAllocateDate(): static
    {
        return $this->setPayDateType('allocate');
    }

    /**
     * @inheritDoc
     */
    protected function validation(): void
    {
        if (empty($this->merchantID)) {
            throw PaymentException::required('MerchantID');
        }

        if (empty($this->content['StartDate'])) {
            throw PaymentException::required('StartDate');
        }

        if (empty($this->content['EndDate'])) {
            throw PaymentException::required('EndDate');
        }
    }

    // 以下方法不適用於此查詢

    /**
     * @inheritDoc
     */
    public function setMerchantTradeNo(string $tradeNo): static
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setTotalAmount(int $amount): static
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setTradeDesc(string $desc): static
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setItemName(string $name): static
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setReturnURL(string $url): static
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getChoosePayment(): string
    {
        return '';
    }
}
