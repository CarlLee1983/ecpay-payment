<?php

/**
 * 定期定額付款結果通知處理範例。
 *
 * 此檔案用於接收綠界的定期定額扣款結果通知（PeriodReturnURL）。
 * 每次定期定額扣款完成後，綠界會發送通知至此網址。
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Notifications\RecurringNotify;

// 載入設定
$config = require __DIR__ . '/_config.php';

// 建立定期定額通知處理器
$notify = new RecurringNotify(
    $config['hash_key'],
    $config['hash_iv']
);

// 接收 POST 資料
$postData = $_POST;

// 驗證通知資料
if (!$notify->verify($postData)) {
    error_log('ECPay recurring notification verification failed');
    echo '0|CheckMacValue Error';
    exit;
}

// 驗證成功，處理扣款結果
$merchantTradeNo = $notify->getMerchantTradeNo();
$tradeNo = $notify->getTradeNo();
$periodAmount = $notify->getPeriodAmount();
$periodType = $notify->getPeriodType();
$frequency = $notify->getFrequency();
$execTimes = $notify->getExecTimes();
$totalSuccessTimes = $notify->getTotalSuccessTimes();

if ($notify->isSuccess()) {
    // 扣款成功
    error_log("定期定額扣款成功: {$merchantTradeNo}");
    error_log("本次扣款金額: {$periodAmount}");
    error_log("週期類型: {$periodType}");
    error_log("執行頻率: {$frequency}");
    error_log("總執行次數: {$execTimes}");
    error_log("已成功次數: {$totalSuccessTimes}");

    // 更新訂閱狀態
    // updateSubscriptionPayment($merchantTradeNo, $totalSuccessTimes);

    // 檢查是否為最後一期
    if ($totalSuccessTimes >= $execTimes) {
        error_log("定期定額已完成所有期數");
        // markSubscriptionCompleted($merchantTradeNo);
    }
} else {
    // 扣款失敗
    $rtnCode = $notify->getRtnCode();
    $rtnMsg = $notify->getRtnMsg();

    error_log("定期定額扣款失敗: {$merchantTradeNo}");
    error_log("失敗原因: {$rtnCode} - {$rtnMsg}");
    error_log("已成功次數: {$totalSuccessTimes} / {$execTimes}");

    // 記錄失敗，可能需要通知消費者更新信用卡資訊
    // recordPaymentFailure($merchantTradeNo, $rtnCode, $rtnMsg);
}

// 回應綠界
echo $notify->getSuccessResponse();
