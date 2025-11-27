<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 超商代碼付款。
 */
class CvsPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::CVS;

    /**
     * 繳費期限最小值（分鐘）。
     */
    private const int MIN_STORE_EXPIRE_DATE = 1;

    /**
     * 繳費期限最大值（分鐘）。
     */
    private const int MAX_STORE_EXPIRE_DATE = 43200; // 30 天

    /**
     * @inheritDoc
     */
    #[\Override]
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::CVS->value;
    }

    /**
     * 設定指定超商。
     *
     * @param string $subPayment 超商代碼（CVS, OK, FAMILY, HILIFE, IBON）
     * @return static
     */
    public function setChooseSubPayment(string $subPayment): static
    {
        $this->content['ChooseSubPayment'] = $subPayment;

        return $this;
    }

    /**
     * 設定繳費期限（分鐘）。
     *
     * @param int $minutes 分鐘數（1-43200）
     * @return static
     */
    public function setStoreExpireDate(int $minutes): static
    {
        if ($minutes < self::MIN_STORE_EXPIRE_DATE || $minutes > self::MAX_STORE_EXPIRE_DATE) {
            throw PaymentException::invalid(
                'StoreExpireDate',
                sprintf('分鐘數必須介於 %d 至 %d 之間', self::MIN_STORE_EXPIRE_DATE, self::MAX_STORE_EXPIRE_DATE)
            );
        }

        $this->content['StoreExpireDate'] = $minutes;

        return $this;
    }

    /**
     * 設定繳費描述 1。
     *
     * @param string $desc 描述（最多 20 字）
     * @return static
     */
    public function setDesc1(string $desc): static
    {
        if (mb_strlen($desc) > 20) {
            throw PaymentException::tooLong('Desc_1', 20);
        }

        $this->content['Desc_1'] = $desc;

        return $this;
    }

    /**
     * 設定繳費描述 2。
     *
     * @param string $desc 描述（最多 20 字）
     * @return static
     */
    public function setDesc2(string $desc): static
    {
        if (mb_strlen($desc) > 20) {
            throw PaymentException::tooLong('Desc_2', 20);
        }

        $this->content['Desc_2'] = $desc;

        return $this;
    }

    /**
     * 設定繳費描述 3。
     *
     * @param string $desc 描述（最多 20 字）
     * @return static
     */
    public function setDesc3(string $desc): static
    {
        if (mb_strlen($desc) > 20) {
            throw PaymentException::tooLong('Desc_3', 20);
        }

        $this->content['Desc_3'] = $desc;

        return $this;
    }

    /**
     * 設定繳費描述 4。
     *
     * @param string $desc 描述（最多 20 字）
     * @return static
     */
    public function setDesc4(string $desc): static
    {
        if (mb_strlen($desc) > 20) {
            throw PaymentException::tooLong('Desc_4', 20);
        }

        $this->content['Desc_4'] = $desc;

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
    #[\Override]
    protected function validation(): void
    {
        $this->validatorBaseParam();
    }
}
