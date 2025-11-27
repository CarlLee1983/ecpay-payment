<?php

/**
 * API 端點返回付款資料給前端範例。
 *
 * 使用情境：
 * 1. 前端透過 AJAX/Fetch 呼叫此 API
 * 2. 後端返回 JSON 格式的付款資料
 * 3. 前端使用 JavaScript 動態建立表單並提交
 *
 * 前端 JavaScript 範例：
 *
 * ```javascript
 * async function createPayment(orderData) {
 *     const response = await fetch('/api/payment', {
 *         method: 'POST',
 *         headers: { 'Content-Type': 'application/json' },
 *         body: JSON.stringify(orderData)
 *     });
 *
 *     const result = await response.json();
 *
 *     if (result.success) {
 *         // 動態建立表單並提交
 *         const form = document.createElement('form');
 *         form.method = 'POST';
 *         form.action = result.data.action;
 *
 *         Object.entries(result.data.fields).forEach(([name, value]) => {
 *             const input = document.createElement('input');
 *             input.type = 'hidden';
 *             input.name = name;
 *             input.value = value;
 *             form.appendChild(input);
 *         });
 *
 *         document.body.appendChild(form);
 *         form.submit();
 *     } else {
 *         alert(result.message);
 *     }
 * }
 * ```
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use CarlLee\EcPayPayment\Factories\OperationFactory;
use CarlLee\EcPayPayment\FormBuilder;

// 設定 JSON 回應標頭
header('Content-Type: application/json; charset=utf-8');

// 載入設定
$config = require __DIR__ . '/_config.php';

// =============================================================================
// 接收前端 JSON 請求
// =============================================================================
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// 模擬請求資料（實際使用時從 $input 取得）
$orderData = [
    'order_id' => $input['order_id'] ?? ('API' . date('YmdHis') . rand(100, 999)),
    'amount' => $input['amount'] ?? 2000,
    'description' => $input['description'] ?? 'API 訂單',
    'items' => $input['items'] ?? '測試商品',
    'payment_method' => $input['payment_method'] ?? 'credit', // credit, atm, cvs, barcode
];

// =============================================================================
// 驗證請求資料
// =============================================================================
if ($orderData['amount'] <= 0) {
    echo json_encode([
        'success' => false,
        'message' => '金額必須大於 0',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// =============================================================================
// 建立付款請求
// =============================================================================
try {
    $factory = new OperationFactory([
        'merchant_id' => $config['merchant_id'],
        'hash_key' => $config['hash_key'],
        'hash_iv' => $config['hash_iv'],
    ]);

    // 根據付款方式選擇對應的操作類別
    $paymentType = match ($orderData['payment_method']) {
        'credit' => 'credit_payment',
        'atm' => 'atm_payment',
        'cvs' => 'cvs_payment',
        'barcode' => 'barcode_payment',
        default => 'all_in_one',
    };

    $payment = $factory->make($paymentType)
        ->setMerchantTradeNo($orderData['order_id'])
        ->setTotalAmount($orderData['amount'])
        ->setTradeDesc($orderData['description'])
        ->setItemName($orderData['items'])
        ->setReturnURL($config['return_url'])
        ->setOrderResultURL($config['order_result_url'])
        ->setClientBackURL($config['client_back_url']);

    // ATM/CVS/BARCODE 需要設定取號通知網址
    if (in_array($orderData['payment_method'], ['atm', 'cvs', 'barcode'])) {
        $payment->setPaymentInfoURL($config['payment_info_url'] ?? $config['return_url']);
    }

    // =============================================================================
    // 返回付款資料給前端
    // =============================================================================
    $formBuilder = new FormBuilder($config['server']);

    echo json_encode([
        'success' => true,
        'data' => [
            'action' => $formBuilder->getActionUrl($payment),
            'fields' => $formBuilder->getFields($payment),
            'order_id' => $orderData['order_id'],
        ],
    ], JSON_UNESCAPED_UNICODE);
} catch (\Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE);
}

