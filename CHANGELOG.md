# Changelog

所有重要的變更都會記錄在此檔案中。

此專案遵循 [語意化版本](https://semver.org/lang/zh-TW/) 規範。

## [1.0.0] - 2025-11-27

### 新增

#### 付款操作 (Operations)
- `AllInOne` - 全方位金流
- `CreditPayment` - 信用卡一次付清
- `CreditInstallment` - 信用卡分期付款
- `CreditRecurring` - 信用卡定期定額
- `AtmPayment` - ATM 虛擬帳號
- `CvsPayment` - 超商代碼
- `BarcodePayment` - 超商條碼
- `WebAtmPayment` - 網路 ATM
- `ApplePayPayment` - Apple Pay
- `TwqrPayment` - TWQR 行動支付
- `BnplPayment` - 無卡分期 (BNPL)
- `WechatPayment` - 微信支付
- `EcPayPayPayment` - 綠界 PAY

#### 信用卡操作 (Actions)
- `CreditAction` - 請款、退款、取消授權

#### 查詢操作 (Queries)
- `QueryOrder` - 查詢訂單
- `QueryCreditDetail` - 信用卡明細查詢
- `QueryRecurringOrder` - 定期定額訂單查詢
- `DownloadMerchantBalance` - 下載對帳檔
- `DownloadCreditBalance` - 下載信用卡撥款對帳檔

#### 通知處理 (Notifications)
- `PaymentNotify` - 付款結果通知處理
- `AtmNotify` - ATM/CVS/BARCODE 取號通知處理
- `RecurringNotify` - 定期定額扣款通知處理
- `BnplNotify` - 無卡分期申請通知處理

#### 基礎設施
- `OperationFactory` - 操作工廠，支援別名建立
- `FormBuilder` - 表單產生器，支援自動提交、JSON 輸出
- `CheckMacEncoder` - CheckMacValue 計算與驗證
- `NotifyVerifier` - 通知驗證器

#### Laravel 整合
- `EcPayPaymentServiceProvider` - 服務提供者
- `PaymentCoordinator` - 付款協調器
- Facade 支援

#### 其他
- 完整的參數常數類別（ChoosePayment、ActionType、PeriodType 等）
- 168 個單元測試
- 完整的範例程式碼
- 詳細的 README 文件

[1.0.0]: https://github.com/CarlLee1983/ecpay-payment/releases/tag/v1.0.0

