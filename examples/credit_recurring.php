<?php

/**
 * 信用卡定期定額範例。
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

// 建立定期定額付款 - 每月扣款 299 元，共 12 期
$payment = $factory->make('credit_recurring')
    ->setMerchantTradeNo('REC' . time())
    ->setTotalAmount(299) // 首次授權金額
    ->setTradeDesc('月費訂閱')
    ->setItemName('進階會員月費')
    ->setReturnURL($config['return_url'])
    ->monthly(299, 12) // 每月 299 元，共 12 期
    ->setPeriodReturnURL($config['return_url']); // 定期定額結果通知

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
