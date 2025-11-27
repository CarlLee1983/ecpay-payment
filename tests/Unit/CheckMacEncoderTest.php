<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Parameter\EncryptType;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * CheckMacEncoder 測試。
 */
class CheckMacEncoderTest extends TestCase
{
    private CheckMacEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->encoder = new CheckMacEncoder(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV,
            EncryptType::SHA256
        );
    }

    public function testGenerateCheckMacValue(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'TEST123456789',
            'MerchantTradeDate' => '2024/01/01 00:00:00',
            'PaymentType' => 'aio',
            'TotalAmount' => 1000,
            'TradeDesc' => '測試訂單',
            'ItemName' => '測試商品',
            'ReturnURL' => 'https://example.com/callback',
            'ChoosePayment' => 'ALL',
            'EncryptType' => 1,
        ];

        $checkMac = $this->encoder->generateCheckMacValue($data);

        $this->assertNotEmpty($checkMac);
        $this->assertEquals(64, strlen($checkMac)); // SHA256 長度為 64
        $this->assertEquals(strtoupper($checkMac), $checkMac); // 應為大寫
    }

    public function testEncodePayloadAddsCheckMacValue(): void
    {
        $payload = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'TEST123456789',
            'TotalAmount' => 1000,
        ];

        $encoded = $this->encoder->encodePayload($payload);

        $this->assertArrayHasKey('CheckMacValue', $encoded);
        $this->assertNotEmpty($encoded['CheckMacValue']);
    }

    public function testVerifyResponseWithValidCheckMac(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'TEST123456789',
            'TotalAmount' => 1000,
        ];

        // 先產生 CheckMacValue
        $encoded = $this->encoder->encodePayload($data);

        // 驗證應通過
        $this->assertTrue($this->encoder->verifyResponse($encoded));
    }

    public function testVerifyResponseWithInvalidCheckMac(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'TEST123456789',
            'TotalAmount' => 1000,
            'CheckMacValue' => 'INVALID_CHECK_MAC_VALUE',
        ];

        $this->assertFalse($this->encoder->verifyResponse($data));
    }

    public function testVerifyResponseWithoutCheckMac(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'TEST123456789',
        ];

        $this->assertFalse($this->encoder->verifyResponse($data));
    }

    public function testVerifyOrFailThrowsException(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'CheckMacValue' => 'INVALID',
        ];

        $this->expectException(PaymentException::class);

        $this->encoder->verifyOrFail($data);
    }

    public function testCreateStaticMethod(): void
    {
        $encoder = CheckMacEncoder::create(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV,
            1
        );

        $this->assertInstanceOf(CheckMacEncoder::class, $encoder);
    }

    public function testCheckMacValueIsDeterministic(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'Amount' => 100,
        ];

        $checkMac1 = $this->encoder->generateCheckMacValue($data);
        $checkMac2 = $this->encoder->generateCheckMacValue($data);

        $this->assertEquals($checkMac1, $checkMac2);
    }

    public function testCheckMacValueChangesWithDifferentData(): void
    {
        $data1 = ['Amount' => 100];
        $data2 = ['Amount' => 200];

        $checkMac1 = $this->encoder->generateCheckMacValue($data1);
        $checkMac2 = $this->encoder->generateCheckMacValue($data2);

        $this->assertNotEquals($checkMac1, $checkMac2);
    }
}
