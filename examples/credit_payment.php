<?php

/**
 * 信用卡一次付清範例。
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

// 建立信用卡付款
$payment = $factory->make('credit_payment')
    ->setMerchantTradeNo('ORDER' . time())
    ->setTotalAmount(1000)
    ->setTradeDesc('測試訂單')
    ->setItemName('測試商品#數量 1')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url'])
    ->setNeedExtraPaidInfo('Y');

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
