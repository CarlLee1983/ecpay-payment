<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Laravel\Facades;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Laravel\Services\PaymentCoordinator;
use Illuminate\Support\Facades\Facade;

/**
 * ECPay Payment Facade。
 *
 * @method static Content make(string $alias, ?callable $configure = null, array $parameters = [])
 * @method static string buildForm(string $alias, ?callable $configure = null, string $submitText = '前往付款')
 * @method static string autoSubmit(string $alias, ?callable $configure = null, string $loadingText = '正在導向付款頁面...')
 * @method static array getFields(string $alias, ?callable $configure = null)
 * @method static string toJson(string $alias, ?callable $configure = null)
 *
 * @see PaymentCoordinator
 */
class EcPayPayment extends Facade
{
    /**
     * 取得 Facade 的服務容器綁定名稱。
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return PaymentCoordinator::class;
    }
}
