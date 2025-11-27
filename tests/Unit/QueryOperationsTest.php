<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Queries\DownloadCreditBalance;
use CarlLee\EcPayPayment\Queries\DownloadMerchantBalance;
use CarlLee\EcPayPayment\Queries\QueryCreditDetail;
use CarlLee\EcPayPayment\Queries\QueryOrder;
use CarlLee\EcPayPayment\Queries\QueryRecurringOrder;
use CarlLee\EcPayPayment\Tests\TestCase;

/**
 * 查詢操作測試。
 */
class QueryOperationsTest extends TestCase
{
    public function testQueryOrderPayload(): void
    {
        $query = new QueryOrder(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $query->setMerchantTradeNo('ORDER123');

        $payload = $query->getContent();

        $this->assertEquals(self::TEST_MERCHANT_ID, $payload['MerchantID']);
        $this->assertEquals('ORDER123', $payload['MerchantTradeNo']);
        $this->assertArrayHasKey('CheckMacValue', $payload);
    }

    public function testQueryOrderRequestPath(): void
    {
        $query = new QueryOrder(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->assertEquals('/Cashier/QueryTradeInfo/V5', $query->getRequestPath());
    }

    public function testQueryCreditDetailPayload(): void
    {
        $query = new QueryCreditDetail(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $query->setMerchantTradeNo('ORDER123');

        $payload = $query->getContent();

        $this->assertEquals(self::TEST_MERCHANT_ID, $payload['MerchantID']);
        $this->assertEquals('ORDER123', $payload['MerchantTradeNo']);
        $this->assertArrayHasKey('CheckMacValue', $payload);
    }

    public function testQueryCreditDetailRequestPath(): void
    {
        $query = new QueryCreditDetail(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->assertEquals('/CreditDetail/QueryTrade/V2', $query->getRequestPath());
    }

    public function testQueryRecurringOrderPayload(): void
    {
        $query = new QueryRecurringOrder(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $query->setMerchantTradeNo('REC123');

        $payload = $query->getContent();

        $this->assertEquals(self::TEST_MERCHANT_ID, $payload['MerchantID']);
        $this->assertEquals('REC123', $payload['MerchantTradeNo']);
        $this->assertArrayHasKey('CheckMacValue', $payload);
    }

    public function testQueryRecurringOrderRequestPath(): void
    {
        $query = new QueryRecurringOrder(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->assertEquals('/Cashier/QueryCreditCardPeriodInfo', $query->getRequestPath());
    }

    public function testDownloadMerchantBalancePayload(): void
    {
        $query = new DownloadMerchantBalance(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $query
            ->setBeginDate('2024-01-01')
            ->setEndDate('2024-01-31')
            ->byPaymentDate();

        $payload = $query->getContent();

        $this->assertEquals(self::TEST_MERCHANT_ID, $payload['MerchantID']);
        $this->assertEquals('2024-01-01', $payload['DateType'] === '2' ? $payload['BeginDate'] : null);
        $this->assertArrayHasKey('CheckMacValue', $payload);
    }

    public function testDownloadMerchantBalanceRequestPath(): void
    {
        $query = new DownloadMerchantBalance(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->assertEquals('/MerchantTradeQuery/FundingReconDetail', $query->getRequestPath());
    }

    public function testDownloadCreditBalancePayload(): void
    {
        $query = new DownloadCreditBalance(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $query
            ->setStartDate('2024-01-01')
            ->setEndDate('2024-01-31')
            ->byCloseDate();

        $payload = $query->getContent();

        $this->assertEquals(self::TEST_MERCHANT_ID, $payload['MerchantID']);
        $this->assertArrayHasKey('CheckMacValue', $payload);
    }

    public function testDownloadCreditBalanceRequestPath(): void
    {
        $query = new DownloadCreditBalance(
            self::TEST_MERCHANT_ID,
            self::TEST_HASH_KEY,
            self::TEST_HASH_IV
        );

        $this->assertEquals('/CreditDetail/FundingReconDetail', $query->getRequestPath());
    }
}
