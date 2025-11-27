<?php

/**
 * 信用卡單筆明細查詢範例。
 *
 * 此為 Server-to-Server API，用於查詢信用卡交易明細。
 * 可查詢授權、請款、退款等狀態。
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

// 建立查詢請求
$query = $factory->make('queries.query_credit_detail')
    ->setMerchantTradeNo('ORDER123456789'); // 要查詢的訂單編號

echo "信用卡明細查詢 Payload:\n";
print_r($query->getContent());

/*
 * 實際發送請求範例：
 *
 * $client = new \GuzzleHttp\Client();
 * $response = $client->post(
 *     'https://payment.ecpay.com.tw/CreditDetail/QueryTrade/V2',
 *     [
 *         'form_params' => $query->getContent(),
 *     ]
 * );
 *
 * $result = json_decode($response->getBody()->getContents(), true);
 *
 * // 檢查回傳結果
 * if ($result['RtnValue']['ExecStatus'] == '0') {
 *     echo "授權狀態: " . $result['RtnValue']['status'] . "\n";
 *     echo "授權碼: " . $result['RtnValue']['auth_code'] . "\n";
 *     echo "授權金額: " . $result['RtnValue']['amount'] . "\n";
 *     echo "已請款金額: " . $result['RtnValue']['close_data'][0]['close_amount'] . "\n";
 * }
 *
 * // 回傳資料結構說明
 * // status: 目前狀態 (0=已關帳, 1=已授權, 2=關帳失敗, 3=關帳處理中)
 * // auth_code: 授權碼
 * // amount: 授權金額
 * // close_data: 請款資料陣列
 * // refund_data: 退款資料陣列
 */

echo "\n";
echo "API URL: https://payment.ecpay.com.tw/CreditDetail/QueryTrade/V2\n";
echo "測試環境 URL: https://payment-stage.ecpay.com.tw/CreditDetail/QueryTrade/V2\n";
