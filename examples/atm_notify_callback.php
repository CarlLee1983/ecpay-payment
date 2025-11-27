<?php

/**
 * ATM/CVS/BARCODE 取號結果通知處理範例。
 *
 * 此檔案用於接收綠界的取號結果通知（PaymentInfoURL）。
 * 當消費者選擇 ATM/超商代碼/超商條碼付款時，綠界會先通知取號結果。
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Notifications\AtmNotify;

// 載入設定
$config = require __DIR__ . '/_config.php';

// 建立取號通知處理器
$notify = new AtmNotify(
    $config['hash_key'],
    $config['hash_iv']
);

// 接收 POST 資料
$postData = $_POST;

// 驗證通知資料
if (!$notify->verify($postData)) {
    error_log('ECPay ATM notification verification failed');
    echo '0|CheckMacValue Error';
    exit;
}

// 驗證成功，處理取號結果
if ($notify->isSuccess()) {
    $merchantTradeNo = $notify->getMerchantTradeNo();
    $tradeNo = $notify->getTradeNo();
    $tradeAmt = $notify->getTradeAmt();
    $paymentType = $notify->getPaymentType();

    // 根據付款方式取得不同資訊
    if (str_starts_with($paymentType, 'ATM')) {
        // ATM 虛擬帳號
        $bankCode = $notify->getBankCode();
        $vAccount = $notify->getvAccount();
        $expireDate = $notify->getExpireDate();

        error_log("ATM 取號成功: {$merchantTradeNo}");
        error_log("銀行代碼: {$bankCode}");
        error_log("虛擬帳號: {$vAccount}");
        error_log("繳費期限: {$expireDate}");

        // 儲存虛擬帳號資訊，通知消費者
        // saveAtmInfo($merchantTradeNo, $bankCode, $vAccount, $expireDate);
    } elseif (str_starts_with($paymentType, 'CVS')) {
        // 超商代碼
        $paymentNo = $notify->getPaymentNo();
        $expireDate = $notify->getExpireDate();

        error_log("CVS 取號成功: {$merchantTradeNo}");
        error_log("繳費代碼: {$paymentNo}");
        error_log("繳費期限: {$expireDate}");

        // 儲存繳費代碼，通知消費者
        // saveCvsInfo($merchantTradeNo, $paymentNo, $expireDate);
    } elseif (str_starts_with($paymentType, 'BARCODE')) {
        // 超商條碼
        $barcode1 = $notify->getBarcode1();
        $barcode2 = $notify->getBarcode2();
        $barcode3 = $notify->getBarcode3();
        $expireDate = $notify->getExpireDate();

        error_log("BARCODE 取號成功: {$merchantTradeNo}");
        error_log("條碼 1: {$barcode1}");
        error_log("條碼 2: {$barcode2}");
        error_log("條碼 3: {$barcode3}");
        error_log("繳費期限: {$expireDate}");

        // 儲存條碼資訊，通知消費者
        // saveBarcodeInfo($merchantTradeNo, $barcode1, $barcode2, $barcode3, $expireDate);
    }
} else {
    $rtnCode = $notify->getRtnCode();
    $rtnMsg = $notify->getRtnMsg();
    error_log("取號失敗: {$rtnCode} - {$rtnMsg}");
}

// 回應綠界
echo $notify->getSuccessResponse();
