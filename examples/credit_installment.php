<?php

/**
 * 信用卡分期付款範例。
 *
 * 支援 3、6、12、18、24、30 期分期。
 * 注意：分期需申請開通，且有最低消費金額限制。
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

// 建立信用卡分期付款
$payment = $factory->make('credit_installment')
    ->setMerchantTradeNo('INST' . time())
    ->setTotalAmount(10000) // 分期通常有最低金額限制
    ->setTradeDesc('信用卡分期付款測試')
    ->setItemName('高單價商品')
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    // 設定可用的分期期數（可多選）
    ->setCreditInstallment(3, 6, 12); // 提供 3、6、12 期選擇

// 或者只提供單一分期選項
// ->setCreditInstallment(12); // 只能選 12 期

// 產生表單
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單
echo $formBuilder->autoSubmit($payment);
