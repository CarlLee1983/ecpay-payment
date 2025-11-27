<?php

/**
 * Apple Pay 付款範例。
 *
 * 注意：使用 Apple Pay 需先向綠界申請開通。
 * 消費者需使用 Safari 瀏覽器並在 iOS/macOS 裝置上操作。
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

// 建立 Apple Pay 付款
$payment = $factory->make('apple_pay_payment')
    ->setMerchantTradeNo('APPLE' . time())
    ->setTotalAmount(999)
    ->setTradeDesc('Apple Pay 付款測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url']);

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
