<?php

/**
 * 微信支付範例。
 *
 * 注意：使用微信支付需先向綠界申請開通。
 * 消費者透過微信掃碼或 H5 方式進行付款。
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

// 建立微信支付
$payment = $factory->make('wechat_payment')
    ->setMerchantTradeNo('WECHAT' . time())
    ->setTotalAmount(100)
    ->setTradeDesc('微信支付測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url']);

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
