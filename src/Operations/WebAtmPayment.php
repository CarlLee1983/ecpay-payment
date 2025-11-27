<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 網路 ATM 付款。
 *
 * 消費者透過網路 ATM 進行即時轉帳付款。
 */
class WebAtmPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::WEB_ATM;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::WEB_ATM->value;
    }

    /**
     * 設定指定銀行。
     *
     * @param string $subPayment 銀行代碼（如 BOT, FIRST, CHINATRUST 等）
     * @return static
     */
    public function setChooseSubPayment(string $subPayment): static
    {
        $this->content['ChooseSubPayment'] = $subPayment;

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
