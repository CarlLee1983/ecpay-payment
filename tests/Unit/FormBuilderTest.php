<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\FormBuilder;
use CarlLee\EcPayPayment\Operations\CreditPayment;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * FormBuilder 測試。
 */
class FormBuilderTest extends TestCase
{
    private FormBuilder $formBuilder;
    private CreditPayment $payment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->formBuilder = new FormBuilder('https://payment-stage.ecpay.com.tw');

        $this->payment = new CreditPayment(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->payment
            ->setMerchantTradeNo('ORDER123')
            ->setTotalAmount(1000)
            ->setTradeDesc('測試')
            ->setItemName('商品')
            ->setReturnURL('https://example.com/callback');
    }

    public function testBuildGeneratesForm(): void
    {
        $html = $this->formBuilder->build($this->payment);

        $this->assertStringContainsString('<form', $html);
        $this->assertStringContainsString('method="post"', $html);
        $this->assertStringContainsString('action="https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5"', $html);
        $this->assertStringContainsString('<input type="hidden"', $html);
        $this->assertStringContainsString('<button type="submit">', $html);
    }

    public function testBuildWithCustomFormId(): void
    {
        $html = $this->formBuilder->build($this->payment, 'my-form');

        $this->assertStringContainsString('id="my-form"', $html);
    }

    public function testBuildWithCustomSubmitText(): void
    {
        $html = $this->formBuilder->build($this->payment, 'form', '確認付款');

        $this->assertStringContainsString('確認付款', $html);
    }

    public function testAutoSubmitGeneratesAutoSubmitForm(): void
    {
        $html = $this->formBuilder->autoSubmit($this->payment);

        $this->assertStringContainsString('<!DOCTYPE html>', $html);
        $this->assertStringContainsString('<script>', $html);
        $this->assertStringContainsString('.submit()', $html);
        $this->assertStringContainsString('正在導向綠界付款頁面', $html);
    }

    public function testAutoSubmitWithCustomLoadingText(): void
    {
        $html = $this->formBuilder->autoSubmit($this->payment, 'form', '載入中...');

        $this->assertStringContainsString('載入中...', $html);
    }

    public function testGetFields(): void
    {
        $fields = $this->formBuilder->getFields($this->payment);

        $this->assertIsArray($fields);
        $this->assertArrayHasKey('MerchantID', $fields);
        $this->assertArrayHasKey('MerchantTradeNo', $fields);
        $this->assertArrayHasKey('TotalAmount', $fields);
        $this->assertArrayHasKey('CheckMacValue', $fields);
    }

    public function testGetActionUrl(): void
    {
        $url = $this->formBuilder->getActionUrl($this->payment);

        $this->assertEquals(
            'https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5',
            $url
        );
    }

    public function testToJson(): void
    {
        $json = $this->formBuilder->toJson($this->payment);

        $this->assertJson($json);

        $data = json_decode($json, true);
        $this->assertArrayHasKey('action', $data);
        $this->assertArrayHasKey('fields', $data);
    }

    public function testSetServerUrl(): void
    {
        $this->formBuilder->setServerUrl('https://payment.ecpay.com.tw/');

        $this->assertEquals('https://payment.ecpay.com.tw', $this->formBuilder->getServerUrl());
    }

    public function testFormFieldsAreHtmlEncoded(): void
    {
        $this->payment->setTradeDesc('Test<script>alert("xss")</script>');

        $html = $this->formBuilder->build($this->payment);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }
}
