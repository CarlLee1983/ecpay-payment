<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * TWQR 行動支付付款。
 *
 * 消費者透過掃描 QR Code 進行行動支付。
 */
class TwqrPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::TWQR;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::TWQR->value;
    }

    /**
     * @inheritDoc
     */
    protected function validation(): void
    {
        $this->validatorBaseParam();
    }
}
