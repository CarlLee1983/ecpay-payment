<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Notifications\BnplNotify;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * BnplNotify 無卡分期申請結果通知測試。
 */
class BnplNotifyTest extends TestCase
{
    private BnplNotify $notify;
    private CheckMacEncoder $encoder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->notify = new BnplNotify(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->encoder = new CheckMacEncoder(
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testVerifyBnplNotification(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'BNPL123',
            'RtnCode' => '1',
            'RtnMsg' => 'apply succeeded',
            'TradeNo' => 'ECPAY123',
            'TradeAmt' => 10000,
            'PaymentType' => 'BNPL_URICH',
            'TradeDate' => '2024/12/25 14:30:00',
            'BNPLTradeNo' => 'BNPL202412250001',
            'BNPLInstallment' => '12',
        ];

        $data = $this->encoder->encodePayload($data);

        $this->assertTrue($this->notify->verify($data));
    }

    public function testIsApproved(): void
    {
        $data = [
            'RtnCode' => '1',
            'PaymentType' => 'BNPL_URICH',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isApproved());
        $this->assertTrue($this->notify->isSuccess());
        $this->assertFalse($this->notify->isPending());
        $this->assertFalse($this->notify->isFailed());
    }

    public function testIsPending(): void
    {
        $data = [
            'RtnCode' => '2',
            'PaymentType' => 'BNPL_URICH',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isPending());
        $this->assertFalse($this->notify->isApproved());
        $this->assertFalse($this->notify->isSuccess());
        $this->assertFalse($this->notify->isFailed());
    }

    public function testIsFailed(): void
    {
        $data = [
            'RtnCode' => '10100001',
            'PaymentType' => 'BNPL_URICH',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isFailed());
        $this->assertFalse($this->notify->isApproved());
        $this->assertFalse($this->notify->isPending());
        $this->assertFalse($this->notify->isSuccess());
    }

    public function testGetBNPLTradeNo(): void
    {
        $data = ['BNPLTradeNo' => 'BNPL202412250001'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('BNPL202412250001', $this->notify->getBNPLTradeNo());
    }

    public function testGetBNPLInstallment(): void
    {
        $data = ['BNPLInstallment' => '12'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(12, $this->notify->getBNPLInstallment());
    }

    public function testGetTradeAmt(): void
    {
        $data = ['TradeAmt' => '10000'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals(10000, $this->notify->getTradeAmt());
    }

    public function testGetTradeDate(): void
    {
        $data = ['TradeDate' => '2024/12/25 14:30:00'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('2024/12/25 14:30:00', $this->notify->getTradeDate());
    }

    public function testGetStoreID(): void
    {
        $data = ['StoreID' => 'STORE001'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('STORE001', $this->notify->getStoreID());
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

    public function testGetPaymentType(): void
    {
        $data = ['PaymentType' => 'BNPL_URICH'];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertEquals('BNPL_URICH', $this->notify->getPaymentType());
    }

    public function testFullBnplNotification(): void
    {
        $data = [
            'MerchantID' => self::TEST_MERCHANT_ID,
            'MerchantTradeNo' => 'ORDER20241225001',
            'StoreID' => 'STORE001',
            'RtnCode' => '1',
            'RtnMsg' => 'apply succeeded',
            'TradeNo' => '2412251430123456',
            'TradeAmt' => 30000,
            'PaymentType' => 'BNPL_URICH',
            'TradeDate' => '2024/12/25 14:30:00',
            'CustomField1' => 'user_123',
            'CustomField2' => '',
            'CustomField3' => '',
            'CustomField4' => '',
            'BNPLTradeNo' => 'BNPL202412250001',
            'BNPLInstallment' => '6',
        ];
        $data = $this->encoder->encodePayload($data);

        $this->notify->verify($data);

        $this->assertTrue($this->notify->isApproved());
        $this->assertEquals(self::TEST_MERCHANT_ID, $this->notify->getMerchantID());
        $this->assertEquals('ORDER20241225001', $this->notify->getMerchantTradeNo());
        $this->assertEquals('STORE001', $this->notify->getStoreID());
        $this->assertEquals('2412251430123456', $this->notify->getTradeNo());
        $this->assertEquals(30000, $this->notify->getTradeAmt());
        $this->assertEquals('BNPL_URICH', $this->notify->getPaymentType());
        $this->assertEquals('BNPL202412250001', $this->notify->getBNPLTradeNo());
        $this->assertEquals(6, $this->notify->getBNPLInstallment());
        $this->assertEquals('user_123', $this->notify->getCustomField(1));
    }

    public function testGetSuccessResponse(): void
    {
        $this->assertEquals('1|OK', $this->notify->getSuccessResponse());
    }
}
