<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Operations\AtmPayment;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * AtmPayment 測試。
 */
class AtmPaymentTest extends TestCase
{
    private AtmPayment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->payment = new AtmPayment(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testGetChoosePayment(): void
    {
        $this->assertEquals('ATM', $this->payment->getChoosePayment());
    }

    public function testSetExpireDate(): void
    {
        $this->payment
            ->setMerchantTradeNo('ATM123')
            ->setTotalAmount(1000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setExpireDate(7);

        $payload = $this->payment->getPayload();

        $this->assertEquals(7, $payload['ExpireDate']);
    }

    public function testSetExpireDateTooLong(): void
    {
        $this->expectException(PaymentException::class);

        $this->payment->setExpireDate(61);
    }

    public function testSetExpireDateTooShort(): void
    {
        $this->expectException(PaymentException::class);

        $this->payment->setExpireDate(0);
    }

    public function testSetPaymentInfoURL(): void
    {
        $this->payment
            ->setMerchantTradeNo('ATM123')
            ->setTotalAmount(1000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setPaymentInfoURL('https://example.com/info');

        $payload = $this->payment->getPayload();

        $this->assertEquals('https://example.com/info', $payload['PaymentInfoURL']);
    }

    public function testSetChooseSubPayment(): void
    {
        $this->payment
            ->setMerchantTradeNo('ATM123')
            ->setTotalAmount(1000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setChooseSubPayment('BOT');

        $payload = $this->payment->getPayload();

        $this->assertEquals('BOT', $payload['ChooseSubPayment']);
    }

    public function testCompletePayload(): void
    {
        $this->payment
            ->setMerchantTradeNo('ATM123')
            ->setTotalAmount(1000)
            ->setTradeDesc('ATM 付款測試')
            ->setItemName('測試商品')
            ->setReturnURL('https://example.com/callback')
            ->setExpireDate(7)
            ->setPaymentInfoURL('https://example.com/info');

        $payload = $this->payment->getContent();

        $this->assertEquals(self::TEST_MERCHANT_ID, $payload['MerchantID']);
        $this->assertEquals('ATM123', $payload['MerchantTradeNo']);
        $this->assertEquals(1000, $payload['TotalAmount']);
        $this->assertEquals('ATM', $payload['ChoosePayment']);
        $this->assertArrayHasKey('CheckMacValue', $payload);
    }
}
