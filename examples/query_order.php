<?php

/**
 * 查詢訂單範例。
 *
 * 此為 Server-to-Server API，用於查詢訂單狀態。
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

// 建立查詢訂單請求
$query = $factory->make('queries.query_order')
    ->setMerchantTradeNo('ORDER123456789'); // 要查詢的訂單編號

// 取得已加上 CheckMacValue 的內容
$payload = $query->getContent();

echo "查詢訂單 Payload:\n";
print_r($payload);

/*
 * 實際發送請求需要使用 HTTP Client，例如：
 *
 * // 使用 Guzzle
 * $client = new \GuzzleHttp\Client();
 * $response = $client->post(
 *     'https://payment.ecpay.com.tw/Cashier/QueryTradeInfo/V5',
 *     [
 *         'form_params' => $payload,
 *     ]
 * );
 *
 * $result = $response->getBody()->getContents();
 * parse_str($result, $data);
 *
 * // 驗證 CheckMacValue
 * $encoder = $factory->getEncoder();
 * if ($encoder->verifyResponse($data)) {
 *     echo "訂單狀態: " . $data['TradeStatus'] . "\n";
 *     echo "交易金額: " . $data['TradeAmt'] . "\n";
 * }
 *
 * // Laravel 中可使用 Http Facade
 * $response = Http::asForm()->post(
 *     'https://payment.ecpay.com.tw/Cashier/QueryTradeInfo/V5',
 *     $payload
 * );
 */

echo "\n";
echo "API URL: https://payment.ecpay.com.tw/Cashier/QueryTradeInfo/V5\n";
echo "測試環境 URL: https://payment-stage.ecpay.com.tw/Cashier/QueryTradeInfo/V5\n";
