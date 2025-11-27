<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Laravel;

use CarlLee\EcPayPayment\Factories\OperationFactory;
use CarlLee\EcPayPayment\Factories\OperationFactoryInterface;
use CarlLee\EcPayPayment\FormBuilder;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Infrastructure\NotifyVerifier;
use CarlLee\EcPayPayment\Laravel\Services\PaymentCoordinator;
use CarlLee\EcPayPayment\Parameter\EncryptType;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

/**
 * ECPay Payment Laravel 服務提供者。
 */
class EcPayPaymentServiceProvider extends ServiceProvider
{
    /**
     * 註冊服務。
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/ecpay-payment.php',
            'ecpay-payment'
        );

        $this->registerFactory();
        $this->registerFormBuilder();
        $this->registerEncoder();
        $this->registerNotifyVerifier();
        $this->registerCoordinator();
        $this->registerBindings();
    }

    /**
     * 啟動服務。
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/ecpay-payment.php' => config_path('ecpay-payment.php'),
            ], 'ecpay-payment-config');
        }
    }

    /**
     * 註冊工廠。
     */
    protected function registerFactory(): void
    {
        $this->app->singleton(OperationFactoryInterface::class, function (Application $app) {
            $config = $app['config']->get('ecpay-payment', []);

            return new OperationFactory([
                'merchant_id' => $config['merchant_id'] ?? '',
                'hash_key' => $config['hash_key'] ?? '',
                'hash_iv' => $config['hash_iv'] ?? '',
                'encrypt_type' => $config['encrypt_type'] ?? 1,
                'aliases' => $config['factory']['aliases'] ?? [],
                'initializers' => $this->resolveInitializers($config['factory']['initializers'] ?? []),
            ]);
        });

        $this->app->alias(OperationFactoryInterface::class, OperationFactory::class);
        $this->app->alias(OperationFactoryInterface::class, 'ecpay.payment.factory');
    }

    /**
     * 註冊表單產生器。
     */
    protected function registerFormBuilder(): void
    {
        $this->app->singleton(FormBuilder::class, function (Application $app) {
            $server = $app['config']->get('ecpay-payment.server', 'https://payment-stage.ecpay.com.tw');

            return new FormBuilder($server);
        });

        $this->app->alias(FormBuilder::class, 'ecpay.payment.form');
    }

    /**
     * 註冊編碼器。
     */
    protected function registerEncoder(): void
    {
        $this->app->singleton(CheckMacEncoder::class, function (Application $app) {
            $config = $app['config']->get('ecpay-payment', []);

            return new CheckMacEncoder(
                $config['hash_key'] ?? '',
                $config['hash_iv'] ?? '',
                EncryptType::from($config['encrypt_type'] ?? 1)
            );
        });

        $this->app->alias(CheckMacEncoder::class, 'ecpay.payment.encoder');
    }

    /**
     * 註冊通知驗證器。
     */
    protected function registerNotifyVerifier(): void
    {
        $this->app->singleton(NotifyVerifier::class, function (Application $app) {
            $config = $app['config']->get('ecpay-payment', []);

            return new NotifyVerifier(
                $config['hash_key'] ?? '',
                $config['hash_iv'] ?? '',
                EncryptType::from($config['encrypt_type'] ?? 1)
            );
        });

        $this->app->alias(NotifyVerifier::class, 'ecpay.payment.verifier');
    }

    /**
     * 註冊協調器。
     */
    protected function registerCoordinator(): void
    {
        $this->app->singleton(PaymentCoordinator::class, function (Application $app) {
            return new PaymentCoordinator(
                $app->make(OperationFactoryInterface::class),
                $app->make(FormBuilder::class)
            );
        });

        $this->app->alias(PaymentCoordinator::class, 'ecpay.payment');
    }

    /**
     * 註冊便利綁定。
     */
    protected function registerBindings(): void
    {
        $bindings = $this->app['config']->get('ecpay-payment.bindings', []);

        foreach ($bindings as $key => $alias) {
            $this->app->bind("ecpay.payment.{$key}", function (Application $app) use ($alias) {
                return $app->make(OperationFactoryInterface::class)->make($alias);
            });
        }
    }

    /**
     * 解析初始化程式。
     *
     * @param array<int, string|callable> $initializers 初始化程式
     * @return array<int, callable>
     */
    protected function resolveInitializers(array $initializers): array
    {
        return array_map(function ($initializer) {
            if (is_string($initializer) && class_exists($initializer)) {
                return $this->app->make($initializer);
            }

            return $initializer;
        }, $initializers);
    }

    /**
     * 取得提供的服務。
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            OperationFactoryInterface::class,
            OperationFactory::class,
            FormBuilder::class,
            CheckMacEncoder::class,
            NotifyVerifier::class,
            PaymentCoordinator::class,
            'ecpay.payment.factory',
            'ecpay.payment.form',
            'ecpay.payment.encoder',
            'ecpay.payment.verifier',
            'ecpay.payment',
        ];
    }
}
