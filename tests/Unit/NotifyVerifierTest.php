<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Infrastructure\NotifyVerifier;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * NotifyVerifier 測試。
 */
class NotifyVerifierTest extends TestCase
{
    private NotifyVerifier $verifier;
    private CheckMacEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->verifier = new NotifyVerifier(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->encoder = new CheckMacEncoder(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testVerifyValidData(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'TradeNo' => 'ECPAY123',
            'RtnCode' => '1',
        ];

        $data = $this->encoder->encodePayload($data);

        $this->assertTrue($this->verifier->verify($data));
    }

    public function testVerifyInvalidData(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'CheckMacValue' => 'INVALID',
        ];

        $this->assertFalse($this->verifier->verify($data));
    }

    public function testVerifyOrFailWithValidData(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'TradeNo' => 'ECPAY123',
        ];

        $data = $this->encoder->encodePayload($data);

        $result = $this->verifier->verifyOrFail($data);

        $this->assertIsArray($result);
        $this->assertEquals(self::TEST_MERCHANT_ID, $result['MerchantID']);
    }

    public function testVerifyOrFailWithInvalidData(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'CheckMacValue' => 'INVALID',
        ];

        $this->expectException(PaymentException::class);

        $this->verifier->verifyOrFail($data);
    }

    public function testIsPaymentSuccess(): void
    {
        $this->assertTrue($this->verifier->isPaymentSuccess(['RtnCode' => '1']));
        $this->assertFalse($this->verifier->isPaymentSuccess(['RtnCode' => '0']));
        $this->assertFalse($this->verifier->isPaymentSuccess([]));
    }

    public function testGetSuccessResponse(): void
    {
        $this->assertEquals('1|OK', $this->verifier->getSuccessResponse());
    }

    public function testGetValue(): void
    {
        $data = [
            'MerchantTradeNo' => 'ORDER123',
            'TradeAmt' => '1000',
        ];

        $this->assertEquals('ORDER123', $this->verifier->getValue($data, 'MerchantTradeNo'));
        $this->assertEquals('1000', $this->verifier->getValue($data, 'TradeAmt'));
        $this->assertNull($this->verifier->getValue($data, 'NonExistent'));
        $this->assertEquals('default', $this->verifier->getValue($data, 'NonExistent', 'default'));
    }

    public function testCreateFromConfig(): void
    {
        $verifier = NotifyVerifier::create(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->assertInstanceOf(NotifyVerifier::class, $verifier);
    }
}
