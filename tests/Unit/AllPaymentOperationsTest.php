<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Factories\OperationFactory;
use CarlLee\EcPayPayment\Operations\AllInOne;
use CarlLee\EcPayPayment\Operations\ApplePayPayment;
use CarlLee\EcPayPayment\Operations\BarcodePayment;
use CarlLee\EcPayPayment\Operations\BnplPayment;
use CarlLee\EcPayPayment\Operations\EcPayPayPayment;
use CarlLee\EcPayPayment\Operations\TwqrPayment;
use CarlLee\EcPayPayment\Operations\WebAtmPayment;
use CarlLee\EcPayPayment\Operations\WechatPayment;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * 所有付款操作類別測試。
 */
class AllPaymentOperationsTest extends TestCase
{
    private OperationFactory $factory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->factory = new OperationFactory($this->getTestCredentials());
    }

    private function createBasePayment(Content $payment): Content
    {
        return $payment
            ->setMerchantTradeNo('TEST' . time())
            ->setTotalAmount(1000)
            ->setTradeDesc('測試訂單')
            ->setItemName('測試商品')
            ->setReturnURL('https://example.com/callback');
    }

    public function testAllInOnePayment(): void
    {
        /** @var AllInOne $payment */
        $payment = $this->factory->make('all_in_one');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('ALL', $payload['ChoosePayment']);
        $this->assertEquals('ALL', $payment->getChoosePayment());
    }

    public function testWebAtmPayment(): void
    {
        /** @var WebAtmPayment $payment */
        $payment = $this->factory->make('web_atm_payment');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('WebATM', $payload['ChoosePayment']);
        $this->assertEquals('WebATM', $payment->getChoosePayment());
    }

    public function testApplePayPayment(): void
    {
        /** @var ApplePayPayment $payment */
        $payment = $this->factory->make('apple_pay_payment');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('ApplePay', $payload['ChoosePayment']);
        $this->assertEquals('ApplePay', $payment->getChoosePayment());
    }

    public function testTwqrPayment(): void
    {
        /** @var TwqrPayment $payment */
        $payment = $this->factory->make('twqr_payment');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('TWQR', $payload['ChoosePayment']);
        $this->assertEquals('TWQR', $payment->getChoosePayment());
    }

    public function testBnplPayment(): void
    {
        /** @var BnplPayment $payment */
        $payment = $this->factory->make('bnpl_payment');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('BNPL', $payload['ChoosePayment']);
        $this->assertEquals('BNPL', $payment->getChoosePayment());
    }

    public function testWechatPayment(): void
    {
        /** @var WechatPayment $payment */
        $payment = $this->factory->make('wechat_payment');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('WECHAT', $payload['ChoosePayment']);
        $this->assertEquals('WECHAT', $payment->getChoosePayment());
    }

    public function testEcPayPayPayment(): void
    {
        /** @var EcPayPayPayment $payment */
        $payment = $this->factory->make('ec_pay_pay_payment');

        $this->createBasePayment($payment);
        $payload = $payment->getPayload();

        $this->assertEquals('ECPayPay', $payload['ChoosePayment']);
        $this->assertEquals('ECPayPay', $payment->getChoosePayment());
    }

    public function testBarcodePayment(): void
    {
        /** @var BarcodePayment $payment */
        $payment = $this->factory->make('barcode_payment');

        $this->createBasePayment($payment);
        $payment->setStoreExpireDate(7);
        $payload = $payment->getPayload();

        $this->assertEquals('BARCODE', $payload['ChoosePayment']);
        $this->assertEquals('BARCODE', $payment->getChoosePayment());
        $this->assertEquals(7, $payload['StoreExpireDate']);
    }

    public function testAllPaymentsHaveRequiredFields(): void
    {
        $aliases = [
            'all_in_one',
            'web_atm_payment',
            'apple_pay_payment',
            'twqr_payment',
            'bnpl_payment',
            'wechat_payment',
            'ec_pay_pay_payment',
        ];

        foreach ($aliases as $alias) {
            $payment = $this->factory->make($alias);

            $this->createBasePayment($payment);
            $payload = $payment->getContent();

            $this->assertArrayHasKey('MerchantID', $payload, "Missing MerchantID in {$alias}");
            $this->assertArrayHasKey('MerchantTradeNo', $payload, "Missing MerchantTradeNo in {$alias}");
            $this->assertArrayHasKey('TotalAmount', $payload, "Missing TotalAmount in {$alias}");
            $this->assertArrayHasKey('TradeDesc', $payload, "Missing TradeDesc in {$alias}");
            $this->assertArrayHasKey('ItemName', $payload, "Missing ItemName in {$alias}");
            $this->assertArrayHasKey('ReturnURL', $payload, "Missing ReturnURL in {$alias}");
            $this->assertArrayHasKey('ChoosePayment', $payload, "Missing ChoosePayment in {$alias}");
            $this->assertArrayHasKey('CheckMacValue', $payload, "Missing CheckMacValue in {$alias}");
        }
    }

    public function testAllPaymentsHaveCorrectRequestPath(): void
    {
        $aliases = [
            'all_in_one',
            'web_atm_payment',
            'apple_pay_payment',
            'twqr_payment',
            'bnpl_payment',
            'wechat_payment',
            'ec_pay_pay_payment',
        ];

        foreach ($aliases as $alias) {
            $payment = $this->factory->make($alias);

            $this->assertEquals(
                '/Cashier/AioCheckOut/V5',
                $payment->getRequestPath(),
                "Incorrect request path for {$alias}"
            );
        }
    }
}
