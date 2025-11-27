<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Operations;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;

/**
 * 信用卡一次付清付款。
 */
class CreditPayment extends Content
{
    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::CREDIT;

    /**
     * @inheritDoc
     */
    protected function initContent(): void
    {
        parent::initContent();

        $this->content['ChoosePayment'] = ChoosePayment::CREDIT->value;
    }

    /**
     * 設定是否啟用紅利折抵。
     *
     * @param bool $enable 是否啟用
     * @return static
     */
    public function setRedeem(bool $enable): static
    {
        $this->content['Redeem'] = $enable ? 'Y' : 'N';

        return $this;
    }

    /**
     * 設定是否使用銀聯卡。
     *
     * @param int $unionPay 0=不使用, 1=使用, 2=優先使用
     * @return static
     */
    public function setUnionPay(int $unionPay): static
    {
        if (!in_array($unionPay, [0, 1, 2])) {
            throw PaymentException::invalid('UnionPay', '值必須為 0, 1 或 2');
        }

        $this->content['UnionPay'] = $unionPay;

        return $this;
    }

    /**
     * 設定信用卡記憶卡號識別碼。
     *
     * @param string $memberId 會員識別碼
     * @return static
     */
    public function setMerchantMemberID(string $memberId): static
    {
        $this->content['MerchantMemberID'] = $memberId;

        return $this;
    }

    /**
     * 設定是否使用記憶卡號。
     *
     * @param int $bindingCard 0=不使用, 1=使用
     * @return static
     */
    public function setBindingCard(int $bindingCard): static
    {
        $this->content['BindingCard'] = $bindingCard;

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
