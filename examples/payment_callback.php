<?php

/**
 * 付款結果通知處理範例。
 *
 * 此檔案用於接收綠界的付款結果通知（ReturnURL）。
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Notifications\PaymentNotify;

// 載入設定
$config = require __DIR__ . '/_config.php';

// 建立通知處理器
$notify = new PaymentNotify(
    $config['hash_key'],
    $config['hash_iv']
);

// 接收 POST 資料
$postData = $_POST;

// 驗證通知資料
if (!$notify->verify($postData)) {
    // CheckMacValue 驗證失敗
    error_log('ECPay notification verification failed');
    echo '0|CheckMacValue Error';
    exit;
}

// 驗證成功，處理付款結果
if ($notify->isSuccess()) {
    // 付款成功
    $merchantTradeNo = $notify->getMerchantTradeNo();
    $tradeNo = $notify->getTradeNo();
    $tradeAmt = $notify->getTradeAmt();
    $paymentType = $notify->getPaymentType();

    // 檢查是否為模擬付款
    if ($notify->isSimulatePaid()) {
        error_log("Simulate paid: {$merchantTradeNo}");
    } else {
        // 更新訂單狀態
        // updateOrderStatus($merchantTradeNo, 'paid');

        error_log("Payment success: {$merchantTradeNo}, TradeNo: {$tradeNo}, Amount: {$tradeAmt}");
    }
} else {
    // 付款失敗
    $rtnCode = $notify->getRtnCode();
    $rtnMsg = $notify->getRtnMsg();

    error_log("Payment failed: {$rtnCode} - {$rtnMsg}");
}

// 回應綠界
echo $notify->getSuccessResponse();
