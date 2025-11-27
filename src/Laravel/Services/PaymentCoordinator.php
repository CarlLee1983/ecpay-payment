<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Laravel\Services;

use CarlLee\EcPayPayment\Content;
use CarlLee\EcPayPayment\Factories\OperationFactoryInterface;
use CarlLee\EcPayPayment\FormBuilder;
use InvalidArgumentException;

/**
 * 付款協調器。
 *
 * 封裝 Laravel 端統一流程：取得 operation、設定欄位、產生表單。
 */
class PaymentCoordinator
{
    /**
     * 建立協調器。
     *
     * @param OperationFactoryInterface $factory 操作工廠
     * @param FormBuilder $formBuilder 表單產生器
     */
    public function __construct(
        private readonly OperationFactoryInterface $factory,
        private readonly FormBuilder $formBuilder,
    ) {
    }

    /**
     * 依別名建立付款物件並執行設定回呼。
     *
     * @param string $alias 別名
     * @param callable|null $configure 設定回呼
     * @param array<int, mixed> $parameters 建構參數
     * @return Content
     */
    public function make(string $alias, ?callable $configure = null, array $parameters = []): Content
    {
        $operation = $this->factory->make($alias, $parameters);

        if ($configure !== null) {
            $result = $configure($operation);

            if ($result instanceof Content) {
                $operation = $result;
            } elseif ($result !== null && !$result instanceof Content) {
                throw new InvalidArgumentException('協調器回呼必須回傳 Content 或 null。');
            }
        }

        return $operation;
    }

    /**
     * 建立付款物件並產生 HTML 表單。
     *
     * @param string $alias 別名
     * @param callable|null $configure 設定回呼
     * @param string $submitText 提交按鈕文字
     * @return string HTML 表單
     */
    public function buildForm(string $alias, ?callable $configure = null, string $submitText = '前往付款'): string
    {
        $operation = $this->make($alias, $configure);

        return $this->formBuilder->build($operation, 'ecpay-form', $submitText);
    }

    /**
     * 建立付款物件並產生自動提交表單。
     *
     * @param string $alias 別名
     * @param callable|null $configure 設定回呼
     * @param string $loadingText 載入提示文字
     * @return string HTML 表單
     */
    public function autoSubmit(string $alias, ?callable $configure = null, string $loadingText = '正在導向付款頁面...'): string
    {
        $operation = $this->make($alias, $configure);

        return $this->formBuilder->autoSubmit($operation, 'ecpay-form', $loadingText);
    }

    /**
     * 建立付款物件並取得表單欄位。
     *
     * @param string $alias 別名
     * @param callable|null $configure 設定回呼
     * @return array<string, mixed> 表單欄位
     */
    public function getFields(string $alias, ?callable $configure = null): array
    {
        $operation = $this->make($alias, $configure);

        return $this->formBuilder->getFields($operation);
    }

    /**
     * 建立付款物件並取得 JSON 格式資料。
     *
     * @param string $alias 別名
     * @param callable|null $configure 設定回呼
     * @return string JSON 字串
     */
    public function toJson(string $alias, ?callable $configure = null): string
    {
        $operation = $this->make($alias, $configure);

        return $this->formBuilder->toJson($operation);
    }

    /**
     * 取得工廠實例。
     *
     * @return OperationFactoryInterface
     */
    public function getFactory(): OperationFactoryInterface
    {
        return $this->factory;
    }

    /**
     * 取得表單產生器實例。
     *
     * @return FormBuilder
     */
    public function getFormBuilder(): FormBuilder
    {
        return $this->formBuilder;
    }
}
