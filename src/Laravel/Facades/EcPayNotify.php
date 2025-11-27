<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Laravel\Facades;

use CarlLee\EcPayPayment\Infrastructure\NotifyVerifier;
use Illuminate\Support\Facades\Facade;

/**
 * ECPay Notify Facade。
 *
 * @method static bool verify(array $data)
 * @method static array verifyOrFail(array $data)
 * @method static bool isPaymentSuccess(array $data)
 * @method static string getRtnCode(array $data)
 * @method static string getRtnMsg(array $data)
 * @method static string getMerchantTradeNo(array $data)
 * @method static string getTradeNo(array $data)
 * @method static int getTradeAmt(array $data)
 * @method static string getPaymentType(array $data)
 * @method static string getSuccessResponse()
 *
 * @see NotifyVerifier
 */
class EcPayNotify extends Facade
{
    /**
     * 取得 Facade 的服務容器綁定名稱。
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return NotifyVerifier::class;
    }
}
