<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Actions\CreditAction;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Parameter\ActionType;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * CreditAction 測試。
 */
class CreditActionTest extends TestCase
{
    private CreditAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = new CreditAction(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testCapture(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->setTradeNo('ECPAY123')
            ->capture(1000);

        $payload = $this->action->getPayload();

        $this->assertEquals('C', $payload['Action']);
        $this->assertEquals(1000, $payload['TotalAmount']);
    }

    public function testRefund(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->setTradeNo('ECPAY123')
            ->refund(500);

        $payload = $this->action->getPayload();

        $this->assertEquals('R', $payload['Action']);
        $this->assertEquals(500, $payload['TotalAmount']);
    }

    public function testCancel(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->setTradeNo('ECPAY123')
            ->cancel(1000);

        $payload = $this->action->getPayload();

        $this->assertEquals('E', $payload['Action']);
    }

    public function testAbandon(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->setTradeNo('ECPAY123')
            ->abandon(1000);

        $payload = $this->action->getPayload();

        $this->assertEquals('N', $payload['Action']);
    }

    public function testSetAction(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->setTradeNo('ECPAY123')
            ->setAction(ActionType::CAPTURE)
            ->setTotalAmount(1000);

        $payload = $this->action->getPayload();

        $this->assertEquals('C', $payload['Action']);
    }

    public function testValidationRequiresMerchantTradeNo(): void
    {
        $this->action
            ->setTradeNo('ECPAY123')
            ->capture(1000);

        $this->expectException(PaymentException::class);

        $this->action->getPayload();
    }

    public function testValidationRequiresTradeNo(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->capture(1000);

        $this->expectException(PaymentException::class);

        $this->action->getPayload();
    }

    public function testValidationRequiresAction(): void
    {
        $this->action
            ->setMerchantTradeNo('ORDER123')
            ->setTradeNo('ECPAY123')
            ->setTotalAmount(1000);

        $this->expectException(PaymentException::class);

        $this->action->getPayload();
    }

    public function testInvalidAmount(): void
    {
        $this->expectException(PaymentException::class);

        $this->action->setTotalAmount(0);
    }

    public function testGetRequestPath(): void
    {
        $this->assertEquals('/CreditDetail/DoAction', $this->action->getRequestPath());
    }
}
