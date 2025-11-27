<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 全方位金流付款。
 *
 * 整合所有付款方式，由綠界顯示可用的付款選項。
 */
class AllInOne extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::ALL;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::ALL->value;
    }

    /**
     * 設定忽略的付款方式。
     *
     * @param string $ignorePayment 忽略的付款方式（以 # 分隔）
     * @return static
     */
    public function setIgnorePayment(string $ignorePayment): static
    {
        $this->content['IgnorePayment'] = $ignorePayment;

        return $this;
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
