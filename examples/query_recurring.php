<?php

/**
 * 信用卡定期定額訂單查詢範例。
 *
 * 此為 Server-to-Server API，用於查詢定期定額訂單狀態。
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
$query = $factory->make('queries.query_recurring_order')
    ->setMerchantTradeNo('REC123456789'); // 要查詢的定期定額訂單編號

echo "定期定額訂單查詢 Payload:\n";
print_r($query->getContent());

/*
 * 實際發送請求範例：
 *
 * $client = new \GuzzleHttp\Client();
 * $response = $client->post(
 *     'https://payment.ecpay.com.tw/Cashier/QueryCreditCardPeriodInfo',
 *     [
 *         'form_params' => $query->getContent(),
 *     ]
 * );
 *
 * $result = json_decode($response->getBody()->getContents(), true);
 *
 * if ($result['RtnCode'] == 1) {
 *     echo "週期種類: " . $result['PeriodType'] . "\n";       // D=天, M=月, Y=年
 *     echo "執行頻率: " . $result['Frequency'] . "\n";        // 每幾天/月/年執行
 *     echo "執行次數: " . $result['ExecTimes'] . "\n";        // 總執行次數
 *     echo "已執行次數: " . $result['TotalSuccessTimes'] . "\n";
 *     echo "訂單狀態: " . $result['ExecStatus'] . "\n";       // 1=執行中, 2=已停止
 *
 *     // 執行紀錄
 *     foreach ($result['ExecLog'] as $log) {
 *         echo "  - {$log['TradeNo']} / {$log['TradeDate']} / {$log['amount']} / {$log['RtnCode']}\n";
 *     }
 * }
 */

echo "\n";
echo "API URL: https://payment.ecpay.com.tw/Cashier/QueryCreditCardPeriodInfo\n";
echo "測試環境 URL: https://payment-stage.ecpay.com.tw/Cashier/QueryCreditCardPeriodInfo\n";
