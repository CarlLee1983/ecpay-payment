<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 綠界 PAY 付款。
 *
 * 消費者透過綠界 PAY 進行付款。
 * 注意：使用綠界 PAY 需先向綠界申請開通。
 */
class EcPayPayPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::ECPAY_PAY;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::ECPAY_PAY->value;
    }

    /**
     * 設定語系。
     *
     * @param string $language ENG 或空字串（預設中文）
     * @return static
     */
    public function setLanguage(string $language): static
    {
        $this->content['Language'] = $language;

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
