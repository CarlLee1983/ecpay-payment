<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Notifications\AtmNotify;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * AtmNotify 測試。
 */
class AtmNotifyTest extends TestCase
{
    private AtmNotify $notify;
    private CheckMacEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->notify = new AtmNotify(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->encoder = new CheckMacEncoder(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testVerifyAtmNotification(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'ATM123',
            'RtnCode' => '2',
            'RtnMsg' => '取號成功',
            'TradeNo' => 'ECPAY123',
            'TradeAmt' => 1000,
            'PaymentType' => 'ATM_BOT',
            'BankCode' => '005',
            'vAccount' => '1234567890123456',
            'ExpireDate' => '2024/12/31',
        ];

        $data = $this->encoder->encodePayload($data);

        $this->assertTrue($this->notify->verify($data));
    }

    public function testIsSuccessForAtm(): void
    {
        $data = [
            'RtnCode' => '2',
            'PaymentType' => 'ATM_BOT',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isSuccess());
        $this->assertTrue($this->notify->isAtmSuccess());
    }

    public function testIsSuccessForCvs(): void
    {
        $data = [
            'RtnCode' => '10100073',
            'PaymentType' => 'CVS_IBON',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isSuccess());
        $this->assertTrue($this->notify->isCvsOrBarcodeSuccess());
    }

    public function testIsNotSuccessForAtm(): void
    {
        $data = [
            'RtnCode' => '10100001',
            'PaymentType' => 'ATM_BOT',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertFalse($this->notify->isSuccess());
    }

    public function testGetStoreID(): void
    {
        $data = ['StoreID' => 'STORE001'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('STORE001', $this->notify->getStoreID());
    }

    public function testGetTradeDate(): void
    {
        $data = ['TradeDate' => '2024/12/25 14:30:00'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('2024/12/25 14:30:00', $this->notify->getTradeDate());
    }

    public function testGetCustomField(): void
    {
        $data = [
            'CustomField1' => 'value1',
            'CustomField2' => 'value2',
            'CustomField3' => 'value3',
            'CustomField4' => 'value4',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('value1', $this->notify->getCustomField(1));
        $this->assertEquals('value2', $this->notify->getCustomField(2));
        $this->assertEquals('value3', $this->notify->getCustomField(3));
        $this->assertEquals('value4', $this->notify->getCustomField(4));
        $this->assertEquals('', $this->notify->getCustomField(0));
        $this->assertEquals('', $this->notify->getCustomField(5));
    }

    public function testGetBankCode(): void
    {
        $data = ['BankCode' => '005'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('005', $this->notify->getBankCode());
    }

    public function testGetvAccount(): void
    {
        $data = ['vAccount' => '1234567890123456'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('1234567890123456', $this->notify->getvAccount());
    }

    public function testGetExpireDate(): void
    {
        $data = ['ExpireDate' => '2024/12/31'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('2024/12/31', $this->notify->getExpireDate());
    }

    public function testGetPaymentNo(): void
    {
        $data = ['PaymentNo' => 'CVS123456789'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('CVS123456789', $this->notify->getPaymentNo());
    }

    public function testGetBarcodes(): void
    {
        $data = [
            'Barcode1' => '123456',
            'Barcode2' => '789012',
            'Barcode3' => '345678',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('123456', $this->notify->getBarcode1());
        $this->assertEquals('789012', $this->notify->getBarcode2());
        $this->assertEquals('345678', $this->notify->getBarcode3());
    }

    public function testGetPaymentType(): void
    {
        $data = ['PaymentType' => 'ATM_BOT'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('ATM_BOT', $this->notify->getPaymentType());
    }

    public function testCvsNotification(): void
    {
        $data = [
            'RtnCode' => '10100073',
            'PaymentType' => 'CVS_IBON',
            'PaymentNo' => 'IBON123456',
            'ExpireDate' => '2024/12/31 23:59:59',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isSuccess());
        $this->assertEquals('CVS_IBON', $this->notify->getPaymentType());
        $this->assertEquals('IBON123456', $this->notify->getPaymentNo());
    }
}
