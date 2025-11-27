<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Queries;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 查詢信用卡單筆明細。
 */
class QueryCreditDetail extends Content
{
    /**
     * API 請求路徑。
     */
    protected string $requestPath = '/CreditDetail/QueryTrade/V2';

    /**
     * 付款方式（查詢不需要指定）。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::CREDIT;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        $this->content = [
            'MerchantID' => $this->merchantID,
            'MerchantTradeNo' => '',
            'CreditRefundId' => 0,
            'CreditAmount' => 0,
            'CreditCheckCode' => 0,
        ];
    }

    /**
     * 設定信用卡退款單號。
     *
     * @param int $refundId 退款單號
     * @return static
     */
    public function setCreditRefundId(int $refundId): static
    {
        $this->content['CreditRefundId'] = $refundId;

        return $this;
    }

    /**
     * 設定授權金額。
     *
     * @param int $amount 授權金額
     * @return static
     */
    public function setCreditAmount(int $amount): static
    {
        $this->content['CreditAmount'] = $amount;

        return $this;
    }

    /**
     * 設定檢查碼。
     *
     * @param int $checkCode 檢查碼
     * @return static
     */
    public function setCreditCheckCode(int $checkCode): static
    {
        $this->content['CreditCheckCode'] = $checkCode;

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
