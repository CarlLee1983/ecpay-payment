<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Notifications\RecurringNotify;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * RecurringNotify 測試。
 */
class RecurringNotifyTest extends TestCase
{
    private RecurringNotify $notify;
    private CheckMacEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->notify = new RecurringNotify(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->encoder = new CheckMacEncoder(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testVerifyRecurringNotification(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'REC123',
            'RtnCode' => '1',
            'RtnMsg' => '交易成功',
            'PeriodType' => 'M',
            'Frequency' => 1,
            'ExecTimes' => 12,
            'PeriodAmount' => 299,
            'TotalSuccessTimes' => 3,
        ];

        $data = $this->encoder->encodePayload($data);

        $this->assertTrue($this->notify->verify($data));
    }

    public function testGetPeriodType(): void
    {
        $data = ['PeriodType' => 'M'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('M', $this->notify->getPeriodType());
    }

    public function testGetFrequency(): void
    {
        $data = ['Frequency' => '1'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(1, $this->notify->getFrequency());
    }

    public function testGetExecTimes(): void
    {
        $data = ['ExecTimes' => '12'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(12, $this->notify->getExecTimes());
    }

    public function testGetPeriodAmount(): void
    {
        $data = ['PeriodAmount' => '299'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(299, $this->notify->getPeriodAmount());
    }

    public function testGetTotalSuccessTimes(): void
    {
        $data = ['TotalSuccessTimes' => '5'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(5, $this->notify->getTotalSuccessTimes());
    }

    public function testIsFirstPayment(): void
    {
        $data = ['TotalSuccessTimes' => '1'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isFirstPayment());
    }

    public function testIsNotFirstPayment(): void
    {
        $data = ['TotalSuccessTimes' => '2'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertFalse($this->notify->isFirstPayment());
    }

    public function testIsLastPayment(): void
    {
        $data = [
            'ExecTimes' => '12',
            'TotalSuccessTimes' => '12',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isLastPayment());
    }

    public function testIsNotLastPayment(): void
    {
        $data = [
            'ExecTimes' => '12',
            'TotalSuccessTimes' => '6',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertFalse($this->notify->isLastPayment());
    }

    public function testGetRemainingTimes(): void
    {
        $data = [
            'ExecTimes' => '12',
            'TotalSuccessTimes' => '5',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(7, $this->notify->getRemainingTimes());
    }
}
