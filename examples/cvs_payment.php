<?php

/**
 * 超商代碼付款範例。
 *
 * 消費者取得繳費代碼後，至超商繳費機輸入代碼完成付款。
 * 支援超商：7-11 ibon、全家 FamiPort、萊爾富 Life-ET、OK 超商
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Factories\OperationFactory;
use CarlLee\EcPayPayment\FormBuilder;

// 載入設定
$config = require __DIR__ . '/_config.php';

// 建立工廠
$factory = new OperationFactory([
    'merchant_id' => $config['merchant_id'],
    'hash_key' => $config['hash_key'],
    'hash_iv' => $config['hash_iv'],
]);

// 建立超商代碼付款
$payment = $factory->make('cvs_payment')
    ->setMerchantTradeNo('CVS' . time())
    ->setTotalAmount(500)
    ->setTradeDesc('超商代碼付款測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    // 設定繳費期限（分鐘），預設 10080 分鐘（7 天），最多 43200 分鐘（30 天）
    ->setStoreExpireDate(10080)
    // 設定取號結果通知網址
    ->setPaymentInfoURL($config['return_url'])
    // 可選：設定繳費描述（會顯示在繳費單上）
    ->setDesc1('訂單編號：CVS' . time())
    ->setDesc2('請於期限內繳費')
    ->setDesc3('逾期此代碼將失效')
    ->setDesc4('如有問題請洽客服');

// 可選：指定特定超商
// ->setChooseSubPayment('IBON')  // 7-11 ibon
// ->setChooseSubPayment('FAMILY') // 全家
// ->setChooseSubPayment('HILIFE') // 萊爾富
// ->setChooseSubPayment('OK')     // OK 超商

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
