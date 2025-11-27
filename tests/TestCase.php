<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * 測試基類。
 */
abstract class TestCase extends BaseTestCase
{
    /**
     * 測試用特店編號。
     */
    protected const TEST_MERCHANT_ID = '3002607';

    /**
     * 測試用 HashKey。
     */
    protected const TEST_HASH_KEY = 'pwFHCqoQZGmho4w6';

    /**
     * 測試用 HashIV。
     */
    protected const TEST_HASH_IV = 'EkRm7iFT261dpevs';

    /**
     * 取得測試憑證。
     *
     * @return array{merchant_id: string, hash_key: string, hash_iv: string}
     */
    protected function getTestCredentials(): array
    {
        return [
            'merchant_id' => self::TEST_MERCHANT_ID,
            'hash_key' => self::TEST_HASH_KEY,
            'hash_iv' => self::TEST_HASH_IV,
        ];
    }
}
