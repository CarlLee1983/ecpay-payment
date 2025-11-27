<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 超商條碼付款。
 */
class BarcodePayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::BARCODE;

    /**
     * 繳費期限最小值（天）。
     */
    private const MIN_STORE_EXPIRE_DATE = 1;

    /**
     * 繳費期限最大值（天）。
     */
    private const MAX_STORE_EXPIRE_DATE = 30;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::BARCODE->value;
    }

    /**
     * 設定繳費期限（天）。
     *
     * @param int $days 天數（1-30）
     * @return static
     */
    public function setStoreExpireDate(int $days): static
    {
        if ($days < self::MIN_STORE_EXPIRE_DATE || $days > self::MAX_STORE_EXPIRE_DATE) {
            throw PaymentException::invalid(
                'StoreExpireDate',
                sprintf('天數必須介於 %d 至 %d 之間', self::MIN_STORE_EXPIRE_DATE, self::MAX_STORE_EXPIRE_DATE)
            );
        }

        $this->content['StoreExpireDate'] = $days;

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
    protected function validation(): void
    {
        $this->validatorBaseParam();
    }
}
