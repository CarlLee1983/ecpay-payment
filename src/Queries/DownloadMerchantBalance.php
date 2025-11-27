<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Queries;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;
use CarlLee\EcPayPayment\Parameter\MediaFormat;

/**
 * 下載對帳檔（廠商帳戶餘額查詢）。
 */
class DownloadMerchantBalance extends Content
{
    /**
     * API 請求路徑。
     */
    protected string $requestPath = '/MerchantTradeQuery/FundingReconDetail';

    /**
     * 付款方式（查詢不需要指定）。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::ALL;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        $this->content = [
            'MerchantID' => $this->merchantID,
            'DateType' => '2',
            'BeginDate' => '',
            'EndDate' => '',
            'MediaFormated' => MediaFormat::OLD->value,
        ];
    }

    /**
     * 設定日期類型。
     *
     * @param string $type 2=付款日, 4=撥款日, 6=退款日
     * @return static
     */
    public function setDateType(string $type): static
    {
        if (!in_array($type, ['2', '4', '6'])) {
            throw PaymentException::invalid('DateType', '必須為 2, 4 或 6');
        }

        $this->content['DateType'] = $type;

        return $this;
    }

    /**
     * 設定查詢開始日期。
     *
     * @param \DateTimeInterface|string $date 日期
     * @return static
     */
    public function setBeginDate(\DateTimeInterface|string $date): static
    {
        if ($date instanceof \DateTimeInterface) {
            $date = $date->format('Y-m-d');
        }

        $this->content['BeginDate'] = $date;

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
     * 設定對帳檔格式。
     *
     * @param MediaFormat $format 格式
     * @return static
     */
    public function setMediaFormat(MediaFormat $format): static
    {
        $this->content['MediaFormated'] = $format->value;

        return $this;
    }

    /**
     * 使用付款日查詢。
     *
     * @return static
     */
    public function byPaymentDate(): static
    {
        return $this->setDateType('2');
    }

    /**
     * 使用撥款日查詢。
     *
     * @return static
     */
    public function byAllocationDate(): static
    {
        return $this->setDateType('4');
    }

    /**
     * 使用退款日查詢。
     *
     * @return static
     */
    public function byRefundDate(): static
    {
        return $this->setDateType('6');
    }

    /**
     * @inheritDoc
     */
    protected function validation(): void
    {
        if (empty($this->merchantID)) {
            throw PaymentException::required('MerchantID');
        }

        if (empty($this->content['BeginDate'])) {
            throw PaymentException::required('BeginDate');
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
