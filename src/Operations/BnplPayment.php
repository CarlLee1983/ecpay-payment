<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 無卡分期付款（BNPL - Buy Now Pay Later）。
 *
 * 消費者透過無卡分期方式進行付款。
 */
class BnplPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::BNPL;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::BNPL->value;
    }

    /**
     * 設定無卡分期申請結果通知網址。
     *
     * @param string $url 通知網址
     * @return static
     */
    public function setBNPLPaymentInfoURL(string $url): static
    {
        $this->content['BNPLPaymentInfoURL'] = $url;

        return $this;
    }

    /**
     * @inheritDoc
     */
    protected function validation(): void
    {
        $this->validatorBaseParam();
    }
}
