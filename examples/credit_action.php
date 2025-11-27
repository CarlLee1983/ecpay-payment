<?php

/**
 * 信用卡請款/退款範例。
 *
 * 注意：此操作為 Server-to-Server API，需要使用 EcPayClient 發送請求。
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Factories\OperationFactory;

// 載入設定
$config = require __DIR__ . '/_config.php';

// 建立工廠
$factory = new OperationFactory([
    'merchant_id' => $config['merchant_id'],
    'hash_key' => $config['hash_key'],
    'hash_iv' => $config['hash_iv'],
]);

// 範例 1：請款（關帳）
$captureAction = $factory->make('actions.credit_action')
    ->setMerchantTradeNo('ORDER123456789')
    ->setTradeNo('ECPAY20241126123456')
    ->capture(1000);

echo "請款 Payload:\n";
print_r($captureAction->getContent());

// 範例 2：退款（退刷）
$refundAction = $factory->make('actions.credit_action')
    ->setMerchantTradeNo('ORDER123456789')
    ->setTradeNo('ECPAY20241126123456')
    ->refund(500);

echo "\n退款 Payload:\n";
print_r($refundAction->getContent());

// 範例 3：取消授權
$cancelAction = $factory->make('actions.credit_action')
    ->setMerchantTradeNo('ORDER123456789')
    ->setTradeNo('ECPAY20241126123456')
    ->cancel(1000);

echo "\n取消授權 Payload:\n";
print_r($cancelAction->getContent());

/*
 * 實際發送請求需要使用 HTTP Client，例如：
 *
 * $response = Http::asForm()->post(
 *     'https://payment.ecpay.com.tw/CreditDetail/DoAction',
 *     $captureAction->getContent()
 * );
 */
