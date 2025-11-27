<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Contracts;

/**
 * 付款操作介面。
 *
 * 定義所有付款操作類別必須實作的方法。
 */
interface PaymentInterface
{
    /**
     * 設定特店交易編號。
     *
     * @param string $tradeNo 特店交易編號（不可重複，長度 <= 20）
     * @return static
     */
    public function setMerchantTradeNo(string $tradeNo): static;

    /**
     * 設定交易金額。
     *
     * @param int $amount 交易金額（整數，不可有小數點）
     * @return static
     */
    public function setTotalAmount(int $amount): static;

    /**
     * 設定交易描述。
     *
     * @param string $desc 交易描述
     * @return static
     */
    public function setTradeDesc(string $desc): static;

    /**
     * 設定商品名稱。
     *
     * @param string $name 商品名稱（多項以 # 分隔）
     * @return static
     */
    public function setItemName(string $name): static;

    /**
     * 設定付款結果通知網址（Server 端）。
     *
     * @param string $url 通知網址
     * @return static
     */
    public function setReturnURL(string $url): static;

    /**
     * 取得 API 請求路徑。
     *
     * @return string
     */
    public function getRequestPath(): string;

    /**
     * 取得付款方式。
     *
     * @return string
     */
    public function getChoosePayment(): string;
}
