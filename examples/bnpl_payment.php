<?php

/**
 * 無卡分期（BNPL）付款範例。
 *
 * 消費者無需信用卡，即可進行分期付款。
 * 注意：使用 BNPL 需先向綠界申請開通。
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

// 建立 BNPL 付款
$payment = $factory->make('bnpl_payment')
    ->setMerchantTradeNo('BNPL' . time())
    ->setTotalAmount(3000) // BNPL 通常有最低金額限制
    ->setTradeDesc('無卡分期付款測試')
    ->setItemName('高單價商品')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url']);

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
