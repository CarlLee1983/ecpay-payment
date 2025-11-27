# Laravel 整合使用範例

## 安裝

```bash
composer require carllee/ecpay-payment
```

## 發布設定檔

```bash
php artisan vendor:publish --provider="CarlLee\EcPayPayment\Laravel\EcPayPaymentServiceProvider"
```

## 環境設定

在 `.env` 檔案中設定：

```env
# 測試環境
ECPAY_PAYMENT_SERVER=https://payment-stage.ecpay.com.tw
ECPAY_PAYMENT_MERCHANT_ID=3002607
ECPAY_PAYMENT_HASH_KEY=pwFHCqoQZGmho4w6
ECPAY_PAYMENT_HASH_IV=EkRm7iFT261dpevs

# 回傳網址
ECPAY_PAYMENT_RETURN_URL=https://your-domain.com/payment/callback
ECPAY_PAYMENT_ORDER_RESULT_URL=https://your-domain.com/payment/result
ECPAY_PAYMENT_CLIENT_BACK_URL=https://your-domain.com/
```

## 路由設定

```php
// routes/web.php

use App\Http\Controllers\PaymentController;

// 建立付款
Route::get('/payment/create', [PaymentController::class, 'create'])->name('payment.create');

// 付款結果通知（Server 端）
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// 付款結果頁面（Client 端）
Route::post('/payment/result', [PaymentController::class, 'result'])->name('payment.result');

// ATM/CVS/BARCODE 取號通知
Route::post('/payment/info-callback', [PaymentController::class, 'infoCallback'])->name('payment.info');

// 定期定額扣款通知
Route::post('/payment/period-callback', [PaymentController::class, 'periodCallback'])->name('payment.period');
```

## 排除 CSRF 驗證

綠界的通知是 POST 請求，需要排除 CSRF 驗證：

```php
// app/Http/Middleware/VerifyCsrfToken.php

protected $except = [
    'payment/callback',
    'payment/result',
    'payment/info-callback',
    'payment/period-callback',
];
```

## Controller 完整範例

```php
<?php

namespace App\Http\Controllers;

use CarlLee\EcPayPayment\Laravel\Facades\EcPayPayment;
use CarlLee\EcPayPayment\Laravel\Facades\EcPayNotify;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * 建立信用卡付款。
     */
    public function create()
    {
        return EcPayPayment::autoSubmit('credit_payment', function ($payment) {
            $payment
                ->setMerchantTradeNo('ORDER' . time())
                ->setTotalAmount(1000)
                ->setTradeDesc('測試訂單')
                ->setItemName('測試商品')
                ->setReturnURL(route('payment.callback'))
                ->setOrderResultURL(route('payment.result'))
                ->setClientBackURL(route('home'));
        });
    }

    /**
     * 建立 ATM 虛擬帳號付款。
     */
    public function createAtm()
    {
        return EcPayPayment::autoSubmit('atm_payment', function ($payment) {
            $payment
                ->setMerchantTradeNo('ATM' . time())
                ->setTotalAmount(500)
                ->setTradeDesc('ATM 付款測試')
                ->setItemName('測試商品')
                ->setReturnURL(route('payment.callback'))
                ->setPaymentInfoURL(route('payment.info'))
                ->setExpireDate(7); // 7 天繳費期限
        });
    }

    /**
     * 建立信用卡定期定額。
     */
    public function createRecurring()
    {
        return EcPayPayment::autoSubmit('credit_recurring', function ($payment) {
            $payment
                ->setMerchantTradeNo('REC' . time())
                ->setTotalAmount(299)
                ->setTradeDesc('月費訂閱')
                ->setItemName('進階會員月費')
                ->setReturnURL(route('payment.callback'))
                ->monthly(299, 12) // 每月 299 元，共 12 期
                ->setPeriodReturnURL(route('payment.period'));
        });
    }

    /**
     * 處理付款結果通知（Server 端）。
     * 
     * 重要：此方法必須回傳 1|OK 給綠界。
     */
    public function callback(Request $request)
    {
        $data = $request->all();

        // 驗證 CheckMacValue
        if (!EcPayNotify::verify($data)) {
            logger()->error('ECPay notification verification failed', $data);
            return response('0|CheckMacValue Error');
        }

        // 檢查付款是否成功
        if (EcPayNotify::isPaymentSuccess($data)) {
            $merchantTradeNo = EcPayNotify::getMerchantTradeNo($data);
            $tradeNo = $data['TradeNo'] ?? '';
            $amount = $data['TradeAmt'] ?? 0;

            logger()->info("Payment success: {$merchantTradeNo}", [
                'trade_no' => $tradeNo,
                'amount' => $amount,
            ]);

            // 更新訂單狀態
            // Order::where('merchant_trade_no', $merchantTradeNo)
            //     ->update([
            //         'status' => 'paid',
            //         'ecpay_trade_no' => $tradeNo,
            //         'paid_at' => now(),
            //     ]);
        } else {
            $rtnCode = $data['RtnCode'] ?? '';
            $rtnMsg = $data['RtnMsg'] ?? '';
            logger()->warning("Payment failed: {$rtnCode} - {$rtnMsg}", $data);
        }

        // 必須回傳 1|OK
        return response(EcPayNotify::getSuccessResponse());
    }

    /**
     * 付款結果頁面（Client 端）。
     */
    public function result(Request $request)
    {
        $data = $request->all();

        if (EcPayNotify::verify($data) && EcPayNotify::isPaymentSuccess($data)) {
            return view('payment.success', [
                'merchant_trade_no' => $data['MerchantTradeNo'],
                'trade_no' => $data['TradeNo'] ?? '',
                'amount' => $data['TradeAmt'] ?? 0,
                'payment_type' => $data['PaymentType'] ?? '',
            ]);
        }

        return view('payment.failed', [
            'message' => $data['RtnMsg'] ?? '付款失敗',
        ]);
    }

    /**
     * ATM/CVS/BARCODE 取號結果通知。
     */
    public function infoCallback(Request $request)
    {
        $data = $request->all();

        if (!EcPayNotify::verify($data)) {
            return response('0|CheckMacValue Error');
        }

        $merchantTradeNo = $data['MerchantTradeNo'] ?? '';
        $paymentType = $data['PaymentType'] ?? '';

        if (str_starts_with($paymentType, 'ATM')) {
            // ATM 虛擬帳號
            $bankCode = $data['BankCode'] ?? '';
            $vAccount = $data['vAccount'] ?? '';
            $expireDate = $data['ExpireDate'] ?? '';

            logger()->info("ATM info received: {$merchantTradeNo}", [
                'bank_code' => $bankCode,
                'v_account' => $vAccount,
                'expire_date' => $expireDate,
            ]);

            // 儲存虛擬帳號資訊
            // Order::where('merchant_trade_no', $merchantTradeNo)
            //     ->update([
            //         'bank_code' => $bankCode,
            //         'virtual_account' => $vAccount,
            //         'expire_date' => $expireDate,
            //     ]);

        } elseif (str_starts_with($paymentType, 'CVS')) {
            // 超商代碼
            $paymentNo = $data['PaymentNo'] ?? '';
            $expireDate = $data['ExpireDate'] ?? '';

            logger()->info("CVS info received: {$merchantTradeNo}", [
                'payment_no' => $paymentNo,
                'expire_date' => $expireDate,
            ]);
        }

        return response(EcPayNotify::getSuccessResponse());
    }

    /**
     * 定期定額扣款結果通知。
     */
    public function periodCallback(Request $request)
    {
        $data = $request->all();

        if (!EcPayNotify::verify($data)) {
            return response('0|CheckMacValue Error');
        }

        $merchantTradeNo = $data['MerchantTradeNo'] ?? '';
        $totalSuccessTimes = $data['TotalSuccessTimes'] ?? 0;
        $execTimes = $data['ExecTimes'] ?? 0;

        if (EcPayNotify::isPaymentSuccess($data)) {
            logger()->info("Recurring payment success: {$merchantTradeNo}", [
                'success_times' => "{$totalSuccessTimes}/{$execTimes}",
            ]);

            // 更新訂閱付款紀錄
            // Subscription::where('merchant_trade_no', $merchantTradeNo)
            //     ->update(['paid_periods' => $totalSuccessTimes]);
        } else {
            logger()->warning("Recurring payment failed: {$merchantTradeNo}", $data);
        }

        return response(EcPayNotify::getSuccessResponse());
    }
}
```

## 信用卡請款/退款

```php
use CarlLee\EcPayPayment\Laravel\Facades\EcPayPayment;
use Illuminate\Support\Facades\Http;

// 取得請款請求參數
$payload = EcPayPayment::getPayload('actions.credit_action', function ($action) {
    $action
        ->setMerchantTradeNo('ORDER123')
        ->setTradeNo('ECPAY123456')
        ->capture(1000); // 請款 1000 元
});

// 發送請求
$response = Http::asForm()->post(
    config('ecpay-payment.server') . '/CreditDetail/DoAction',
    $payload
);

$result = $response->body();
parse_str($result, $data);

// 檢查結果
if ($data['RtnCode'] == '1') {
    // 請款成功
}
```

## 查詢訂單

```php
use CarlLee\EcPayPayment\Laravel\Facades\EcPayPayment;
use Illuminate\Support\Facades\Http;

// 取得查詢參數
$payload = EcPayPayment::getPayload('queries.query_order', function ($query) {
    $query->setMerchantTradeNo('ORDER123');
});

// 發送請求
$response = Http::asForm()->post(
    config('ecpay-payment.server') . '/Cashier/QueryTradeInfo/V5',
    $payload
);

$result = $response->body();
parse_str($result, $data);

// 驗證 CheckMacValue
if (EcPayNotify::verify($data)) {
    $tradeStatus = $data['TradeStatus']; // 0=付款失敗, 1=付款成功, 10200095=ATM待付款
}
```

## 注意事項

### 1. ReturnURL 必須可從外部存取

- 確保 ReturnURL 已開放對外連線
- 僅支援 80/443 port
- 不支援中文網址（請使用 punycode）

### 2. 本地開發環境

本地開發時，綠界無法連線到 localhost。建議使用：

- [ngrok](https://ngrok.com/) - 建立臨時公開網址
- [Expose](https://expose.dev/) - Laravel 官方推薦
- 部署到測試伺服器

```bash
# 使用 ngrok
ngrok http 8000

# 將產生的網址設定為 ReturnURL
# 例如：https://abc123.ngrok.io/payment/callback
```

### 3. 測試環境資訊

| 項目 | 值 |
|------|-----|
| 測試環境網址 | https://payment-stage.ecpay.com.tw |
| 特店編號 | 3002607 |
| HashKey | pwFHCqoQZGmho4w6 |
| HashIV | EkRm7iFT261dpevs |
| 測試信用卡號 | 4311-9522-2222-2222 |
| 信用卡安全碼 | 任意三碼數字 |
| 有效月/年 | 大於當前日期 |

### 4. Queue 處理

建議使用 Queue 處理付款通知，避免 timeout：

```php
public function callback(Request $request)
{
    $data = $request->all();

    if (!EcPayNotify::verify($data)) {
        return response('0|CheckMacValue Error');
    }

    // 分派到 Queue 處理
    ProcessPaymentNotification::dispatch($data);

    // 立即回傳 1|OK
    return response(EcPayNotify::getSuccessResponse());
}
```

## 相關資源

- [綠界全方位金流 API 技術文件](https://developers.ecpay.com.tw/?p=2856)
- [綠界介接注意事項](https://developers.ecpay.com.tw/?p=2858)
- [綠界特店管理後台（測試）](https://vendor-stage.ecpay.com.tw/)
