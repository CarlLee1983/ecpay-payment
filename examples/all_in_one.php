<?php

/**
 * 全方位金流範例。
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

// 建立全方位金流付款
$payment = $factory->make('all_in_one')
    ->setMerchantTradeNo('AIO' . time())
    ->setTotalAmount(500)
    ->setTradeDesc('全方位金流測試')
    ->setItemName('商品 A#商品 B')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url'])
    ->setCustomField(1, 'custom_data_1')
    ->setCustomField(2, 'custom_data_2');

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
