<?php

/**
 * 下載對帳檔範例。
 *
 * 此為 Server-to-Server API，用於下載對帳資料。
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

// 範例 1：下載一般對帳檔（依付款日查詢）
$merchantBalance = $factory->make('queries.download_merchant_balance')
    ->setBeginDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->byPaymentDate(); // 依付款日

echo "一般對帳檔 Payload:\n";
print_r($merchantBalance->getContent());

// 範例 2：下載信用卡撥款對帳檔（依關帳日查詢）
$creditBalance = $factory->make('queries.download_credit_balance')
    ->setStartDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->byCloseDate(); // 依關帳日

echo "\n信用卡撥款對帳檔 Payload:\n";
print_r($creditBalance->getContent());

/*
 * 實際發送請求範例：
 *
 * $client = new \GuzzleHttp\Client();
 *
 * // 下載一般對帳檔
 * $response = $client->post(
 *     'https://payment.ecpay.com.tw/MerchantTradeQuery/FundingReconDetail',
 *     [
 *         'form_params' => $merchantBalance->getContent(),
 *     ]
 * );
 *
 * // 回傳的是 CSV 格式資料
 * $csvContent = $response->getBody()->getContents();
 * file_put_contents('merchant_balance.csv', $csvContent);
 *
 * // 下載信用卡撥款對帳檔
 * $response = $client->post(
 *     'https://payment.ecpay.com.tw/CreditDetail/FundingReconDetail',
 *     [
 *         'form_params' => $creditBalance->getContent(),
 *     ]
 * );
 *
 * $csvContent = $response->getBody()->getContents();
 * file_put_contents('credit_balance.csv', $csvContent);
 */

echo "\n";
echo "一般對帳檔 API URL: /MerchantTradeQuery/FundingReconDetail\n";
echo "信用卡對帳檔 API URL: /CreditDetail/FundingReconDetail\n";
