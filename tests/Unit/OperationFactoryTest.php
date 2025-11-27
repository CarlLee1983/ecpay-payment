<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Tests\Unit;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Factories\OperationFactory;
use CarlLee\EcPayPayment\Operations\AllInOne;
use CarlLee\EcPayPayment\Operations\AtmPayment;
use CarlLee\EcPayPayment\Operations\CreditPayment;
use CarlLee\EcPayPayment\Operations\CvsPayment;
use CarlLee\EcPayPayment\Tests\TestCase;
use InvalidArgumentException;

/**
 * OperationFactory 測試。
 */
class OperationFactoryTest extends TestCase
{
    private OperationFactory $factory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->factory = new OperationFactory($this->getTestCredentials());
    }

    public function testMakeAllInOne(): void
    {
        $payment = $this->factory->make('all_in_one');

        $this->assertInstanceOf(AllInOne::class, $payment);
    }

    public function testMakeCreditPayment(): void
    {
        $payment = $this->factory->make('credit_payment');

        $this->assertInstanceOf(CreditPayment::class, $payment);
    }

    public function testMakeAtmPayment(): void
    {
        $payment = $this->factory->make('atm_payment');

        $this->assertInstanceOf(AtmPayment::class, $payment);
    }

    public function testMakeCvsPayment(): void
    {
        $payment = $this->factory->make('cvs_payment');

        $this->assertInstanceOf(CvsPayment::class, $payment);
    }

    public function testMakeWithGroupPrefix(): void
    {
        $payment = $this->factory->make('operations.credit_payment');

        $this->assertInstanceOf(CreditPayment::class, $payment);
    }

    public function testMakeWithFullClassName(): void
    {
        $payment = $this->factory->make(CreditPayment::class);

        $this->assertInstanceOf(CreditPayment::class, $payment);
    }

    public function testMakeWithInvalidAliasThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->factory->make('invalid_operation');
    }

    public function testAliasRegistration(): void
    {
        $this->factory->alias('my_payment', CreditPayment::class);

        $payment = $this->factory->make('my_payment');

        $this->assertInstanceOf(CreditPayment::class, $payment);
    }

    public function testExtendWithCustomResolver(): void
    {
        $this->factory->extend('custom', function (array $params, OperationFactory $factory) {
            return new CreditPayment(
                self::TEST_MERCHANT_ID,
                self::TEST_HASH_KEY,
                self::TEST_HASH_IV
            );
        });

        $payment = $this->factory->make('custom');

        $this->assertInstanceOf(CreditPayment::class, $payment);
    }

    public function testInitializerIsCalled(): void
    {
        $called = false;

        $this->factory->addInitializer(function (Content $content) use (&$called) {
            $called = true;
        });

        $this->factory->make('credit_payment');

        $this->assertTrue($called);
    }

    public function testSetCredentials(): void
    {
        $this->factory->setCredentials('NEW_ID', 'NEW_KEY', 'NEW_IV');

        $credentials = $this->factory->getCredentials();

        $this->assertEquals('NEW_ID', $credentials['merchant_id']);
        $this->assertEquals('NEW_KEY', $credentials['hash_key']);
        $this->assertEquals('NEW_IV', $credentials['hash_iv']);
    }

    public function testConstructorWithConfig(): void
    {
        $factory = new OperationFactory([
            'merchant_id' => 'TEST_ID',
            'hash_key' => 'TEST_KEY',
            'hash_iv' => 'TEST_IV',
            'aliases' => [
                'custom' => CreditPayment::class,
            ],
        ]);

        $credentials = $factory->getCredentials();

        $this->assertEquals('TEST_ID', $credentials['merchant_id']);
    }

    public function testGetEncoder(): void
    {
        $encoder = $this->factory->getEncoder();

        $this->assertNotNull($encoder);
    }
}
