<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Operations\CreditPayment;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * Content 測試。
 */
class ContentTest extends TestCase
{
    private CreditPayment $content;

    protected function setUp(): void
    {
        parent::setUp();

        $this->content = new CreditPayment(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );
    }

    public function testSetMerchantTradeNo(): void
    {
        $tradeNo = 'ORDER123456789';

        $result = $this->content->setMerchantTradeNo($tradeNo);

        $this->assertSame($this->content, $result);
    }

    public function testSetMerchantTradeNoTooLong(): void
    {
        $this->expectException(PaymentException::class);

        $this->content->setMerchantTradeNo(str_repeat('A', 21));
    }

    public function testSetTotalAmount(): void
    {
        $result = $this->content->setTotalAmount(1000);

        $this->assertSame($this->content, $result);
    }

    public function testSetTotalAmountZero(): void
    {
        $this->expectException(PaymentException::class);

        $this->content->setTotalAmount(0);
    }

    public function testSetTotalAmountNegative(): void
    {
        $this->expectException(PaymentException::class);

        $this->content->setTotalAmount(-100);
    }

    public function testSetTradeDesc(): void
    {
        $result = $this->content->setTradeDesc('測試訂單');

        $this->assertSame($this->content, $result);
    }

    public function testSetTradeDescTooLong(): void
    {
        $this->expectException(PaymentException::class);

        $this->content->setTradeDesc(str_repeat('A', 201));
    }

    public function testSetItemName(): void
    {
        $result = $this->content->setItemName('測試商品');

        $this->assertSame($this->content, $result);
    }

    public function testSetItemNameTooLong(): void
    {
        $this->expectException(PaymentException::class);

        $this->content->setItemName(str_repeat('A', 401));
    }

    public function testSetReturnURL(): void
    {
        $result = $this->content->setReturnURL('https://example.com/callback');

        $this->assertSame($this->content, $result);
    }

    public function testSetClientBackURL(): void
    {
        $result = $this->content->setClientBackURL('https://example.com/back');

        $this->assertSame($this->content, $result);
    }

    public function testSetOrderResultURL(): void
    {
        $result = $this->content->setOrderResultURL('https://example.com/result');

        $this->assertSame($this->content, $result);
    }

    public function testSetCustomField(): void
    {
        $result = $this->content->setCustomField(1, 'custom_value');

        $this->assertSame($this->content, $result);
    }

    public function testSetCustomFieldInvalidIndex(): void
    {
        $this->expectException(PaymentException::class);

        $this->content->setCustomField(5, 'value');
    }

    public function testGetPayloadRequiresMerchantTradeNo(): void
    {
        $this->content
            ->setTotalAmount(1000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com');

        $this->expectException(PaymentException::class);

        $this->content->getPayload();
    }

    public function testGetPayloadRequiresTotalAmount(): void
    {
        $this->content
            ->setMerchantTradeNo('ORDER123')
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com');

        $this->expectException(PaymentException::class);

        $this->content->getPayload();
    }

    public function testGetContentIncludesCheckMacValue(): void
    {
        $this->content
            ->setMerchantTradeNo('ORDER123')
            ->setTotalAmount(1000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com');

        $content = $this->content->getContent();

        $this->assertArrayHasKey('CheckMacValue', $content);
    }

    public function testGetRequestPath(): void
    {
        $this->assertEquals('/Cashier/AioCheckOut/V5', $this->content->getRequestPath());
    }

    public function testGetChoosePayment(): void
    {
        $this->assertEquals('Credit', $this->content->getChoosePayment());
    }
}
