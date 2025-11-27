<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | ECPay 介接環境
    |--------------------------------------------------------------------------
    |
    | 預設為綠界提供的測試環境。正式環境請改用
    | https://payment.ecpay.com.tw
    |
    */
    'server' => env('ECPAY_PAYMENT_SERVER', 'https://payment-stage.ecpay.com.tw'),

    /*
    |--------------------------------------------------------------------------
    | 商店憑證設定
    |--------------------------------------------------------------------------
    |
    | MerchantID/HashKey/HashIV 為綠界提供的專屬金鑰。
    |
    | ⚠️  安全性警告：
    | - 請勿將金鑰資訊（HashKey、HashIV）存放或顯示於前端網頁，
    |   如 JavaScript、HTML、CSS 等，避免金鑰被盜取造成損失及資料外洩。
    | - 務必透過 .env 檔案配置金鑰，並確保 .env 不納入版本控制。
    | - 切勿將金鑰硬編碼於程式碼或設定檔中。
    | - 平台商請使用 PlatformID 配對的 HashKey/HashIV 產生 CheckMacValue。
    |
    | 參考：https://developers.ecpay.com.tw/?p=2858
    |
    */
    'merchant_id' => env('ECPAY_PAYMENT_MERCHANT_ID', ''),
    'hash_key' => env('ECPAY_PAYMENT_HASH_KEY', ''),
    'hash_iv' => env('ECPAY_PAYMENT_HASH_IV', ''),

    /*
    |--------------------------------------------------------------------------
    | 回傳網址設定
    |--------------------------------------------------------------------------
    |
    | return_url: Server 端接收付款結果通知網址（必填）
    | order_result_url: Client 端付款完成導回網址
    | client_back_url: 返回商店網址
    |
    | ⚠️  注意事項：
    | - ReturnURL 必須是 Server 端 URL，用於接收綠界後端回傳的付款結果
    | - 請確認 ReturnURL 已開放對外連線
    | - 僅支援 HTTP/HTTPS（80/443 port），指定其他 port 無法接收通知
    | - 不支援中文網址，請使用 punycode 編碼
    | - 收到通知後必須驗證 CheckMacValue 並回傳 1|OK
    | - 若使用 CDN 服務，請設定主機 URL 而非 CDN 網址
    |
    | 參考：https://developers.ecpay.com.tw/?p=2858
    |
    */
    'return_url' => env('ECPAY_PAYMENT_RETURN_URL'),
    'order_result_url' => env('ECPAY_PAYMENT_ORDER_RESULT_URL'),
    'client_back_url' => env('ECPAY_PAYMENT_CLIENT_BACK_URL'),

    /*
    |--------------------------------------------------------------------------
    | 加密類型
    |--------------------------------------------------------------------------
    |
    | 綠界金流 CheckMacValue 加密方式：1 = SHA256（預設）
    |
    */
    'encrypt_type' => env('ECPAY_PAYMENT_ENCRYPT_TYPE', 1),

    /*
    |--------------------------------------------------------------------------
    | 工廠額外設定
    |--------------------------------------------------------------------------
    |
    | aliases: 自訂別名 => 類別對應
    | initializers: 統一設定初始化邏輯
    |
    */
    'factory' => [
        'aliases' => [
            // 'custom.payment' => \App\Payments\CustomPayment::class,
        ],
        'initializers' => [
            // \App\Payments\Initializers\DefaultReturnUrl::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 便利綁定
    |--------------------------------------------------------------------------
    |
    | 可經由 app('ecpay.payment') 解析對應操作物件。
    |
    */
    'bindings' => [
        'all_in_one' => 'operations.all_in_one',
        'credit' => 'operations.credit_payment',
        'atm' => 'operations.atm_payment',
        'cvs' => 'operations.cvs_payment',
        'barcode' => 'operations.barcode_payment',
        'query_order' => 'queries.query_order',
        'query_credit' => 'queries.query_credit_detail',
    ],
];

