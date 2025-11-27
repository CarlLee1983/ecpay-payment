<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Queries;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 查詢訂單。
 */
class QueryOrder extends Content
{
    /**
     * API 請求路徑。
     */
    protected string $requestPath = '/Cashier/QueryTradeInfo/V5';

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
            'MerchantTradeNo' => '',
            'TimeStamp' => time(),
        ];
    }

    /**
     * 設定要查詢的特店交易編號。
     *
     * @param string $tradeNo 特店交易編號
     * @return static
     */
    public function setMerchantTradeNo(string $tradeNo): static
    {
        $this->content['MerchantTradeNo'] = $tradeNo;

        return $this;
    }

    /**
     * 設定平台商編號。
     *
     * @param string $platformId 平台商編號
     * @return static
     */
    public function setPlatformID(string $platformId): static
    {
        $this->content['PlatformID'] = $platformId;

        return $this;
    }

    /**
     * @inheritDoc
     */
    protected function validation(): void
    {
        if (empty($this->merchantID)) {
            throw PaymentException::required('MerchantID');
        }

        if (empty($this->content['MerchantTradeNo'])) {
            throw PaymentException::required('MerchantTradeNo');
        }
    }

    // 以下方法不適用於查詢，覆寫為空實作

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
