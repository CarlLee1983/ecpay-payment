# 綠界金流介接注意事項

本文件整理自[綠界全方位金流 API 技術文件](https://developers.ecpay.com.tw/?p=2858)。

## 呼叫綠界 API

1. **HTTP POST**：所有 API 請使用 HTTP POST 方式傳送
2. **禁止 HTML tag**：參數值不允許使用 `<br>`、`<h1>` 等 HTML 標籤
3. **金鑰安全**：請勿將 HashKey/HashIV 存放或顯示於前端網頁（JavaScript、HTML、CSS）
4. **平台商**：若為平台商身分，請使用 PlatformID 配對的 HashKey/HashIV 產生 CheckMacValue
5. **特殊符號**：傳輸參數不支援特殊符號
6. **URL 編碼**：參數內容若包含 `%26(&)` 及 `%3C(<)`，請先進行 `urldecode()`
7. **時間校正**：主機須進行時間校正，避免時差導致 API 異常
8. **TLS 1.2**：綠界僅支援 TLS 1.2 加密通訊協定
9. **速率限制**：API 呼叫速度過快會收到 HTTP 403，請等候 30 分鐘後重試

## 防火牆設定

### 連線至綠界主機

綠界主機 IP 不固定，請以 FQDN 方式設定：

| 環境 | Domain | Port |
|------|--------|------|
| 正式環境 | payment.ecpay.com.tw | TCP 443 |
| 測試環境 | payment-stage.ecpay.com.tw | TCP 443 |

### 允許綠界主機連入

| 環境 | Domain | Port |
|------|--------|------|
| 正式環境 | postgate.ecpay.com.tw | TCP 443 |
| 測試環境 | postgate-stage.ecpay.com.tw | TCP 443 |

如需固定 IP，請至[綠界線上回報](https://member.ecpay.com.tw/ServiceReply/CreateProblem)申請。

## ReturnURL 付款結果通知

### 重要規則

1. **Server 端 URL**：ReturnURL 為特店的 Server 或主機 URL，用於接收綠界後端回傳的付款結果
2. **開放對外**：請確認 ReturnURL 連線已開放對外
3. **CDN 注意**：若使用 CDN 服務，ReturnURL 請設定主機 URL，不要設定 CDN 網址
4. **驗證 CheckMacValue**：收到參數後必須驗證 CheckMacValue，相符才回傳 `1|OK`
5. **Port 限制**：僅支援 HTTP/HTTPS（80/443 port），指定其他 port 無法接收通知
6. **中文網址**：不支援中文網址，請使用 punycode 編碼（如 `中文.tw` 改成 `xn--fiq228c.tw`）

### PHP 範例

```php
use CarlLee\EcPayPayment\Notifications\PaymentNotify;

// 建立通知處理器
$notify = new PaymentNotify($hashKey, $hashIV);

// 驗證 CheckMacValue
if (!$notify->verify($_POST)) {
    echo '0|CheckMacValue Error';
    exit;
}

// 檢查付款是否成功
if ($notify->isSuccess()) {
    $merchantTradeNo = $notify->getMerchantTradeNo();
    $tradeNo = $notify->getTradeNo();
    $amount = $notify->getTradeAmt();
    
    // 更新訂單狀態...
}

// 必須回傳 1|OK 給綠界
echo $notify->getSuccessResponse();
```

## Laravel 注意事項

### 排除 CSRF 驗證

ReturnURL 接收的是綠界的 POST 請求，需要排除 CSRF 驗證：

```php
// app/Http/Middleware/VerifyCsrfToken.php

protected $except = [
    'payment/callback',
    'payment/result',
];
```

### 路由設定

```php
// routes/web.php

Route::post('/payment/callback', [PaymentController::class, 'callback'])
    ->name('payment.callback');
```

## 常見問題

### Q: 無法收到付款通知？

1. 確認 ReturnURL 已開放對外連線
2. 確認防火牆已設定允許綠界連入
3. 確認 ReturnURL 使用 80 或 443 port
4. 確認未使用中文網址

### Q: CheckMacValue 驗證失敗？

1. 確認使用正確的 HashKey/HashIV
2. 平台商請使用 PlatformID 配對的金鑰
3. 確認參數值未包含 HTML tag 或特殊符號

### Q: 收到 HTTP 403？

API 呼叫速度過快，請降低呼叫頻率並等候 30 分鐘後重試。如有高速存取需求，請聯繫綠界業務人員。

## 參考資源

- [綠界全方位金流 API 技術文件](https://developers.ecpay.com.tw/?p=2856)
- [綠界介接注意事項](https://developers.ecpay.com.tw/?p=2858)
- [綠界測試環境介接資訊](https://developers.ecpay.com.tw/?p=2856)

