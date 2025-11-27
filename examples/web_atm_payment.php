<?php

/**
 * 網路 ATM 付款範例。
 *
 * 消費者透過網路 ATM 進行即時轉帳付款。
 * 需要使用讀卡機和晶片金融卡。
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

// 建立網路 ATM 付款
$payment = $factory->make('web_atm_payment')
    ->setMerchantTradeNo('WATM' . time())
    ->setTotalAmount(1500)
    ->setTradeDesc('網路 ATM 付款測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url']);

// 可選：指定銀行
// ->setChooseSubPayment('BOT')       // 台灣銀行
// ->setChooseSubPayment('CHINATRUST') // 中國信託
// ->setChooseSubPayment('FIRST')     // 第一銀行
// ->setChooseSubPayment('LAND')      // 土地銀行

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
