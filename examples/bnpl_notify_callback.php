<?php

/**
 * 無卡分期申請結果通知處理範例。
 *
 * 此檔案用於接收綠界的無卡分期申請結果通知（BNPLPaymentInfoURL）。
 * 當消費者申請無卡分期完成後，綠界會發送通知至此網址。
 *
 * 注意：此通知僅代表無卡分期申請結果，不代表已付款成功。
 * 付款結果請依 ReturnURL 付款結果通知為主。
 *
 * @see https://developers.ecpay.com.tw/?p=37517
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Notifications\BnplNotify;

// 載入設定
$config = require __DIR__ . '/_config.php';

// 建立無卡分期通知處理器
$notify = new BnplNotify(
    $config['hash_key'],
    $config['hash_iv']
);

// 接收 POST 資料
$postData = $_POST;

// 驗證通知資料
if (!$notify->verify($postData)) {
    error_log('ECPay BNPL notification verification failed');
    echo '0|CheckMacValue Error';
    exit;
}

// 驗證成功，處理申請結果
$merchantTradeNo = $notify->getMerchantTradeNo();
$tradeNo = $notify->getTradeNo();
$tradeAmt = $notify->getTradeAmt();
$bnplTradeNo = $notify->getBNPLTradeNo();
$bnplInstallment = $notify->getBNPLInstallment();

if ($notify->isApproved()) {
    // 申請已核准
    error_log("無卡分期申請已核准: {$merchantTradeNo}");
    error_log("綠界交易編號: {$tradeNo}");
    error_log("交易金額: {$tradeAmt}");
    error_log("無卡分期交易編號: {$bnplTradeNo}");
    error_log("分期期數: {$bnplInstallment}");

    // 更新訂單狀態為「申請已核准」
    // updateOrderBnplStatus($merchantTradeNo, 'approved', $bnplTradeNo, $bnplInstallment);
} elseif ($notify->isPending()) {
    // 申請處理中
    error_log("無卡分期申請處理中: {$merchantTradeNo}");
    error_log("無卡分期交易編號: {$bnplTradeNo}");

    // 更新訂單狀態為「申請處理中」
    // updateOrderBnplStatus($merchantTradeNo, 'pending', $bnplTradeNo);
} else {
    // 申請失敗
    $rtnCode = $notify->getRtnCode();
    $rtnMsg = $notify->getRtnMsg();

    error_log("無卡分期申請失敗: {$merchantTradeNo}");
    error_log("失敗原因: {$rtnCode} - {$rtnMsg}");

    // 更新訂單狀態為「申請失敗」
    // updateOrderBnplStatus($merchantTradeNo, 'failed', null, null, $rtnCode, $rtnMsg);
}

// 回應綠界
echo $notify->getSuccessResponse();
