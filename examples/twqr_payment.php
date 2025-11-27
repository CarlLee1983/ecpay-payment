<?php

/**
 * TWQR 行動支付範例。
 *
 * 消費者透過 TWQR 掃碼進行付款。
 * 注意：使用 TWQR 需先向綠界申請開通。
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

// 建立 TWQR 付款
$payment = $factory->make('twqr_payment')
    ->setMerchantTradeNo('TWQR' . time())
    ->setTotalAmount(200)
    ->setTradeDesc('TWQR 行動支付測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url']);

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
