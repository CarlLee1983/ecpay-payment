<?php

/**
 * 超商條碼付款範例。
 *
 * 消費者列印繳費條碼，至超商櫃檯掃描條碼完成付款。
 * 注意：需列印三段條碼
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

// 建立超商條碼付款
$payment = $factory->make('barcode_payment')
    ->setMerchantTradeNo('BAR' . time())
    ->setTotalAmount(300)
    ->setTradeDesc('超商條碼付款測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    // 設定繳費期限（天），預設 7 天，最多 30 天
    ->setStoreExpireDate(7)
    // 設定取號結果通知網址
    ->setPaymentInfoURL($config['return_url'])
    // 可選：設定繳費描述
    ->setDesc1('訂單編號：BAR' . time())
    ->setDesc2('請列印條碼至超商繳費');

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
