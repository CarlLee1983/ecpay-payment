<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Operations\CreditInstallment;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * CreditInstallment 測試。
 */
class CreditInstallmentTest extends TestCase
{
    private CreditInstallment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->payment = new CreditInstallment(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testGetChoosePayment(): void
    {
        $this->assertEquals('Credit', $this->payment->getChoosePayment());
    }

    public function testSetCreditInstallmentSingle(): void
    {
        $this->payment
            ->setMerchantTradeNo('INST123')
            ->setTotalAmount(10000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setCreditInstallment(12);

        $payload = $this->payment->getPayload();

        $this->assertEquals('12', $payload['CreditInstallment']);
    }

    public function testSetCreditInstallmentMultiple(): void
    {
        $this->payment
            ->setMerchantTradeNo('INST123')
            ->setTotalAmount(10000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setCreditInstallment(3, 6, 12);

        $payload = $this->payment->getPayload();

        $this->assertEquals('3,6,12', $payload['CreditInstallment']);
    }

    public function testValidInstallmentOptions(): void
    {
        // 測試所有有效的分期選項
        $validOptions = [3, 6, 12, 18, 24, 30];

        foreach ($validOptions as $option) {
            $payment = new CreditInstallment(
                self::TEST_MERCHANT_ID,
                self::TEST_HASH_KEY,
                self::TEST_HASH_IV
            );

            $payment
                ->setMerchantTradeNo('INST' . $option)
                ->setTotalAmount(10000)
                ->setTradeDesc('測試')
                ->setItemName('商品')
                ->setReturnURL('https://example.com/callback')
                ->setCreditInstallment($option);

            $payload = $payment->getPayload();

            $this->assertEquals((string) $option, $payload['CreditInstallment']);
        }
    }

    public function testAllInstallmentOptions(): void
    {
        $this->payment
            ->setMerchantTradeNo('INST_ALL')
            ->setTotalAmount(30000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setCreditInstallment(3, 6, 12, 18, 24, 30);

        $payload = $this->payment->getPayload();

        $this->assertEquals('3,6,12,18,24,30', $payload['CreditInstallment']);
    }
}
