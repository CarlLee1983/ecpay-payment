<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 信用卡分期付款。
 */
class CreditInstallment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::CREDIT;

    /**
     * 可用的分期期數。
     *
     * @var array<int>
     */
    private const VALID_INSTALLMENTS = [3, 6, 12, 18, 24, 30];

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::CREDIT->value;
    }

    /**
     * 設定分期期數。
     *
     * @param int ...$periods 分期期數（可多個，如 3, 6, 12）
     * @return static
     */
    public function setCreditInstallment(int ...$periods): static
    {
        foreach ($periods as $period) {
            if (!in_array($period, self::VALID_INSTALLMENTS)) {
                throw PaymentException::invalid(
                    'CreditInstallment',
                    '分期期數必須為 ' . implode(', ', self::VALID_INSTALLMENTS) . ' 其中之一'
                );
            }
        }

        $this->content['CreditInstallment'] = implode(',', $periods);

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

        if (empty($this->content['CreditInstallment'])) {
            throw PaymentException::required('CreditInstallment');
        }
    }
}
