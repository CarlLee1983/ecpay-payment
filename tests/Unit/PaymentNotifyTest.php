<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Notifications\PaymentNotify;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * PaymentNotify 測試。
 */
class PaymentNotifyTest extends TestCase
{
    private PaymentNotify $notify;
    private CheckMacEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->notify = new PaymentNotify(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->encoder = new CheckMacEncoder(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testVerifyWithValidData(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'ORDER123',
            'RtnCode' => '1',
            'RtnMsg' => '交易成功',
            'TradeNo' => 'ECPAY123456',
            'TradeAmt' => 1000,
            'PaymentType' => 'Credit_CreditCard',
        ];

        // 加上有效的 CheckMacValue
        $data = $this->encoder->encodePayload($data);

        $this->assertTrue($this->notify->verify($data));
    }

    public function testVerifyWithInvalidData(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'CheckMacValue' => 'INVALID',
        ];

        $this->assertFalse($this->notify->verify($data));
    }

    public function testVerifyOrFailThrowsException(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'CheckMacValue' => 'INVALID',
        ];

        $this->expectException(PaymentException::class);

        $this->notify->verifyOrFail($data);
    }

    public function testIsSuccessWhenRtnCodeIsOne(): void
    {
        $data = ['RtnCode' => '1'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isSuccess());
    }

    public function testIsSuccessWhenRtnCodeIsNotOne(): void
    {
        $data = ['RtnCode' => '0'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertFalse($this->notify->isSuccess());
    }

    public function testGetRtnCode(): void
    {
        $data = ['RtnCode' => '1'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('1', $this->notify->getRtnCode());
    }

    public function testGetRtnMsg(): void
    {
        $data = ['RtnMsg' => '交易成功'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('交易成功', $this->notify->getRtnMsg());
    }

    public function testGetMerchantTradeNo(): void
    {
        $data = ['MerchantTradeNo' => 'ORDER123'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('ORDER123', $this->notify->getMerchantTradeNo());
    }

    public function testGetTradeNo(): void
    {
        $data = ['TradeNo' => 'ECPAY123'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('ECPAY123', $this->notify->getTradeNo());
    }

    public function testGetTradeAmt(): void
    {
        $data = ['TradeAmt' => '1000'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(1000, $this->notify->getTradeAmt());
    }

    public function testGetPaymentType(): void
    {
        $data = ['PaymentType' => 'Credit_CreditCard'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('Credit_CreditCard', $this->notify->getPaymentType());
    }

    public function testIsSimulatePaid(): void
    {
        $data = ['SimulatePaid' => '1'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isSimulatePaid());
    }

    public function testGetCustomField(): void
    {
        $data = ['CustomField1' => 'value1', 'CustomField2' => 'value2'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('value1', $this->notify->getCustomField(1));
        $this->assertEquals('value2', $this->notify->getCustomField(2));
    }

    public function testGetSuccessResponse(): void
    {
        $this->assertEquals('1|OK', $this->notify->getSuccessResponse());
    }

    public function testIsVerified(): void
    {
        $this->assertFalse($this->notify->isVerified());

        $data = ['test' => 'data'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isVerified());
    }
}
