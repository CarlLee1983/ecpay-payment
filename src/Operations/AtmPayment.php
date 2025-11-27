<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * ATM 虛擬帳號付款。
 */
class AtmPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::ATM;

    /**
     * 有效天數最小值。
     */
    private const MIN_EXPIRE_DATE = 1;

    /**
     * 有效天數最大值。
     */
    private const MAX_EXPIRE_DATE = 60;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::ATM->value;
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
     * 設定付款有效天數。
     *
     * @param int $days 天數（1-60）
     * @return static
     */
    public function setExpireDate(int $days): static
    {
        if ($days < self::MIN_EXPIRE_DATE || $days > self::MAX_EXPIRE_DATE) {
            throw PaymentException::invalid(
                'ExpireDate',
                sprintf('天數必須介於 %d 至 %d 之間', self::MIN_EXPIRE_DATE, self::MAX_EXPIRE_DATE)
            );
        }

        $this->content['ExpireDate'] = $days;

        return $this;
    }

    /**
     * 設定取號結果通知網址。
     *
     * @param string $url 通知網址
     * @return static
     */
    public function setPaymentInfoURL(string $url): static
    {
        $this->content['PaymentInfoURL'] = $url;

        return $this;
    }

    /**
     * 設定 Client 端取號結果通知網址。
     *
     * @param string $url 通知網址
     * @return static
     */
    public function setClientRedirectURL(string $url): static
    {
        $this->content['ClientRedirectURL'] = $url;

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
