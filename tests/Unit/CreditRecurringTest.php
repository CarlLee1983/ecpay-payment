<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Operations\CreditRecurring;
use CarlLee\EcPayPayment\Parameter\PeriodType;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * CreditRecurring 測試。
 */
class CreditRecurringTest extends TestCase
{
    private CreditRecurring $recurring;

    protected function setUp(): void
    {
        parent::setUp();

        $this->recurring = new CreditRecurring(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testMonthlyRecurring(): void
    {
        $this->recurring
            ->setMerchantTradeNo('REC123')
            ->setTotalAmount(100)
            ->setTradeDesc('每月訂閱')
            ->setItemName('月費')
            ->setReturnURL('https://example.com/callback')
            ->monthly(299, 12);

        $payload = $this->recurring->getPayload();

        $this->assertEquals(299, $payload['PeriodAmount']);
        $this->assertEquals('M', $payload['PeriodType']);
        $this->assertEquals(1, $payload['Frequency']);
        $this->assertEquals(12, $payload['ExecTimes']);
    }

    public function testYearlyRecurring(): void
    {
        $this->recurring
            ->setMerchantTradeNo('REC123')
            ->setTotalAmount(100)
            ->setTradeDesc('年費')
            ->setItemName('年度訂閱')
            ->setReturnURL('https://example.com/callback')
            ->yearly(2999, 3);

        $payload = $this->recurring->getPayload();

        $this->assertEquals(2999, $payload['PeriodAmount']);
        $this->assertEquals('Y', $payload['PeriodType']);
        $this->assertEquals(1, $payload['Frequency']);
        $this->assertEquals(3, $payload['ExecTimes']);
    }

    public function testDailyRecurring(): void
    {
        $this->recurring
            ->setMerchantTradeNo('REC123')
            ->setTotalAmount(100)
            ->setTradeDesc('每日')
            ->setItemName('日費')
            ->setReturnURL('https://example.com/callback')
            ->daily(10, 30);

        $payload = $this->recurring->getPayload();

        $this->assertEquals(10, $payload['PeriodAmount']);
        $this->assertEquals('D', $payload['PeriodType']);
        $this->assertEquals(1, $payload['Frequency']);
        $this->assertEquals(30, $payload['ExecTimes']);
    }

    public function testSetPeriodReturnURL(): void
    {
        $this->recurring
            ->setMerchantTradeNo('REC123')
            ->setTotalAmount(100)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->monthly(100, 6)
            ->setPeriodReturnURL('https://example.com/period-callback');

        $payload = $this->recurring->getPayload();

        $this->assertEquals('https://example.com/period-callback', $payload['PeriodReturnURL']);
    }

    public function testInvalidPeriodAmount(): void
    {
        $this->expectException(PaymentException::class);

        $this->recurring->setPeriodAmount(0);
    }

    public function testInvalidFrequency(): void
    {
        $this->expectException(PaymentException::class);

        $this->recurring->setFrequency(0);
    }

    public function testInvalidExecTimes(): void
    {
        $this->expectException(PaymentException::class);

        $this->recurring->setExecTimes(1000);
    }

    public function testValidationRequiresPeriodAmount(): void
    {
        $this->recurring
            ->setMerchantTradeNo('REC123')
            ->setTotalAmount(100)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback')
            ->setPeriodType(PeriodType::MONTH)
            ->setFrequency(1)
            ->setExecTimes(12);

        $this->expectException(PaymentException::class);

        $this->recurring->getPayload();
    }
}
