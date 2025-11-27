<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Actions;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ActionType;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 信用卡請款/退款/取消授權操作。
 */
class CreditAction extends Content
{
    /**
     * API 請求路徑。
     */
    protected string $requestPath = '/CreditDetail/DoAction';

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
            'MerchantTradeNo' => '',
            'TradeNo' => '',
            'Action' => '',
            'TotalAmount' => 0,
        ];
    }

    /**
     * 設定特店交易編號。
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
     * 設定綠界交易編號。
     *
     * @param string $tradeNo 綠界交易編號
     * @return static
     */
    public function setTradeNo(string $tradeNo): static
    {
        $this->content['TradeNo'] = $tradeNo;

        return $this;
    }

    /**
     * 設定操作類型。
     *
     * @param ActionType $action 操作類型
     * @return static
     */
    public function setAction(ActionType $action): static
    {
        $this->content['Action'] = $action->value;

        return $this;
    }

    /**
     * 設定金額。
     *
     * @param int $amount 金額
     * @return static
     */
    public function setTotalAmount(int $amount): static
    {
        if ($amount <= 0) {
            throw PaymentException::invalid('TotalAmount', '金額必須大於 0');
        }

        $this->content['TotalAmount'] = $amount;

        return $this;
    }

    /**
     * 執行請款（關帳）。
     *
     * @param int $amount 請款金額
     * @return static
     */
    public function capture(int $amount): static
    {
        return $this->setAction(ActionType::CAPTURE)->setTotalAmount($amount);
    }

    /**
     * 執行退款（退刷）。
     *
     * @param int $amount 退款金額
     * @return static
     */
    public function refund(int $amount): static
    {
        return $this->setAction(ActionType::REFUND)->setTotalAmount($amount);
    }

    /**
     * 執行取消授權。
     *
     * @param int $amount 取消金額
     * @return static
     */
    public function cancel(int $amount): static
    {
        return $this->setAction(ActionType::CANCEL)->setTotalAmount($amount);
    }

    /**
     * 執行放棄（同取消授權）。
     *
     * @param int $amount 放棄金額
     * @return static
     */
    public function abandon(int $amount): static
    {
        return $this->setAction(ActionType::ABANDON)->setTotalAmount($amount);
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

        if (empty($this->content['TradeNo'])) {
            throw PaymentException::required('TradeNo');
        }

        if (empty($this->content['Action'])) {
            throw PaymentException::required('Action');
        }

        if (empty($this->content['TotalAmount']) || $this->content['TotalAmount'] <= 0) {
            throw PaymentException::required('TotalAmount');
        }
    }

    // 以下方法不適用於此操作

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
