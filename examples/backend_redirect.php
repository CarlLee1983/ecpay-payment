<?php

/**
 * 後端接收前端請求後產生付款表單範例。
 *
 * 使用情境：
 * 1. 前端頁面送出訂單資料到後端
 * 2. 後端驗證訂單後產生付款參數
 * 3. 後端返回自動提交表單，瀏覽器自動 POST 到綠界
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Factories\OperationFactory;
use CarlLee\EcPayPayment\FormBuilder;

// 載入設定
$config = require __DIR__ . '/_config.php';

// =============================================================================
// 模擬接收前端傳來的訂單資料（實際應用中從 $_POST 或 Request 物件取得）
// =============================================================================
$orderData = [
    'order_id' => 'ORD' . date('YmdHis') . rand(100, 999),
    'amount' => 1500,
    'description' => '線上購物訂單',
    'items' => '商品 A x1#商品 B x2',
    'customer_email' => 'customer@example.com',
];

// =============================================================================
// 在此處進行訂單驗證、庫存檢查、訂單寫入資料庫等商業邏輯
// =============================================================================
// validateOrder($orderData);
// checkInventory($orderData);
// $orderId = saveOrderToDatabase($orderData);

// =============================================================================
// 建立付款請求
// =============================================================================
$factory = new OperationFactory([
    'merchant_id' => $config['merchant_id'],
    'hash_key' => $config['hash_key'],
    'hash_iv' => $config['hash_iv'],
]);

$payment = $factory->make('credit_payment')
    ->setMerchantTradeNo($orderData['order_id'])
    ->setTotalAmount($orderData['amount'])
    ->setTradeDesc($orderData['description'])
    ->setItemName($orderData['items'])
    ->setReturnURL($config['return_url'])
    ->setOrderResultURL($config['order_result_url'])
    ->setClientBackURL($config['client_back_url'])
    ->setCustomField(1, $orderData['customer_email']);

// =============================================================================
// 方式一：返回自動提交的 HTML 頁面（最簡單）
// =============================================================================
$formBuilder = new FormBuilder($config['server']);

// 輸出自動提交表單，瀏覽器會自動 POST 到綠界
echo $formBuilder->autoSubmit($payment);

// =============================================================================
// 方式二：如果是 API 端點，返回 JSON 讓前端處理
// =============================================================================
/*
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'data' => [
        'action' => $formBuilder->getActionUrl($payment),
        'fields' => $formBuilder->getFields($payment),
    ],
], JSON_UNESCAPED_UNICODE);
*/

// =============================================================================
// 方式三：返回純表單 HTML（不含自動提交，讓使用者點擊按鈕）
// =============================================================================
/*
echo $formBuilder->build($payment, 'payment-form', '確認付款');
*/

