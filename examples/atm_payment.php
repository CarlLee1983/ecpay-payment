<?php

/**
 * ATM 虛擬帳號付款範例。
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

// 建立 ATM 付款
$payment = $factory->make('atm_payment')
    ->setMerchantTradeNo('ATM' . time())
    ->setTotalAmount(2000)
    ->setTradeDesc('ATM 付款測試')
    ->setItemName('測試商品')
    ->setReturnURL($config['return_url'])
    ->setExpireDate(3) // 3 天內有效
    ->setPaymentInfoURL($config['return_url']); // 取號結果通知

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
