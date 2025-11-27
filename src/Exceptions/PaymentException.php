<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Exceptions;

use CarlLee\EcPay\Core\Exceptions\EcPayException;

/**
 * 金流例外基類。
 */
class PaymentException extends EcPayException
{
    /**
     * 建立驗證失敗例外。
     *
     * @param string $field 欄位名稱
     * @param string $message 錯誤訊息
     * @return static
     */
    public static function validationFailed(string $field, string $message = ''): static
    {
        $msg = $message ?: "欄位 {$field} 驗證失敗";
        return new static($msg);
    }

    /**
     * 建立必填欄位缺失例外。
     *
     * @param string $field 欄位名稱
     * @return static
     */
    public static function required(string $field): static
    {
        return new static("欄位 {$field} 為必填");
    }

    /**
     * 建立欄位值無效例外。
     *
     * @param string $field 欄位名稱
     * @param string $reason 原因
     * @return static
     */
    public static function invalid(string $field, string $reason = ''): static
    {
        $msg = $reason ? "欄位 {$field} 無效：{$reason}" : "欄位 {$field} 無效";
        return new static($msg);
    }

    /**
     * 建立欄位過長例外。
     *
     * @param string $field 欄位名稱
     * @param int $maxLength 最大長度
     * @return static
     */
    public static function tooLong(string $field, int $maxLength): static
    {
        return new static("欄位 {$field} 超過最大長度 {$maxLength}");
    }

    /**
     * 建立 CheckMacValue 驗證失敗例外。
     *
     * @return static
     */
    public static function checkMacValueFailed(): static
    {
        return new static('CheckMacValue 驗證失敗');
    }
}
