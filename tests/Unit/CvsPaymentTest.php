<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Operations\CvsPayment;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * CvsPayment 測試。
 */
class CvsPaymentTest extends TestCase
{
    private CvsPayment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->payment = new CvsPayment(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testGetChoosePayment(): void
    {
        $this->assertEquals('CVS', $this->payment->getChoosePayment());
    }

    public function testSetStoreExpireDate(): void
    {
        $this->payment
            ->setMerchantTradeNo('CVS123')
            ->setTotalAmount(500)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setStoreExpireDate(10080);

        $payload = $this->payment->getPayload();

        $this->assertEquals(10080, $payload['StoreExpireDate']);
    }

    public function testSetStoreExpireDateTooLong(): void
    {
        $this->expectException(PaymentException::class);

        $this->payment->setStoreExpireDate(43201);
    }

    public function testSetDesc(): void
    {
        $this->payment
            ->setMerchantTradeNo('CVS123')
            ->setTotalAmount(500)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setDesc1('描述1')
            ->setDesc2('描述2')
            ->setDesc3('描述3')
            ->setDesc4('描述4');

        $payload = $this->payment->getPayload();

        $this->assertEquals('描述1', $payload['Desc_1']);
        $this->assertEquals('描述2', $payload['Desc_2']);
        $this->assertEquals('描述3', $payload['Desc_3']);
        $this->assertEquals('描述4', $payload['Desc_4']);
    }

    public function testSetChooseSubPayment(): void
    {
        $this->payment
            ->setMerchantTradeNo('CVS123')
            ->setTotalAmount(500)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setChooseSubPayment('IBON');

        $payload = $this->payment->getPayload();

        $this->assertEquals('IBON', $payload['ChooseSubPayment']);
    }

    public function testAmountLimit(): void
    {
        // 超商代碼付款金額上限通常為 20000
        $this->payment
            ->setMerchantTradeNo('CVS123')
            ->setTotalAmount(20000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback');

        $payload = $this->payment->getPayload();

        $this->assertEquals(20000, $payload['TotalAmount']);
    }
}
