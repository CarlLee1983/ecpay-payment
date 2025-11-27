<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment;

use CarlLee\EcPayPayment\Contracts\PaymentInterface;
use CarlLee\EcPayPayment\Exceptions\PaymentException;
use CarlLee\EcPayPayment\Infrastructure\CheckMacEncoder;
use CarlLee\EcPayPayment\Parameter\ChoosePayment;
use CarlLee\EcPayPayment\Parameter\EncryptType;

/**
 * 金流 Content 基礎類別。
 *
 * 所有付款操作類別的基類。
 */
abstract class Content implements PaymentInterface
{
    /**
     * 特店交易編號最大長度。
     */
    public const int MERCHANT_TRADE_NO_MAX_LENGTH = 20;

    /**
     * 交易描述最大長度。
     */
    public const int TRADE_DESC_MAX_LENGTH = 200;

    /**
     * 商品名稱最大長度。
     */
    public const int ITEM_NAME_MAX_LENGTH = 400;

    /**
     * API 請求路徑。
     */
    protected string $requestPath = '/Cashier/AioCheckOut/V5';

    /**
     * 特店編號。
     */
    protected string $merchantID = '';

    /**
     * HashKey。
     */
    protected string $hashKey = '';

    /**
     * HashIV。
     */
    protected string $hashIV = '';

    /**
     * 付款方式。
     */
    protected ChoosePayment $choosePayment = ChoosePayment::ALL;

    /**
     * 加密類型。
     */
    protected EncryptType $encryptType = EncryptType::SHA256;

    /**
     * 內容資料。
     *
     * @var array<string, mixed>
     */
    protected array $content = [];

    /**
     * CheckMac 編碼器。
     */
    protected ?CheckMacEncoder $encoder = null;

    /**
     * 建立 Content 實例。
     *
     * @param string $merchantId 特店編號
     * @param string $hashKey HashKey
     * @param string $hashIV HashIV
     */
    public function __construct(string $merchantId = '', string $hashKey = '', string $hashIV = '')
    {
        $this->setMerchantID($merchantId);
        $this->setHashKey($hashKey);
        $this->setHashIV($hashIV);

        $this->initContent();
    }

    /**
     * 初始化內容。
     */
    protected function initContent(): void
    {
        $this->content = [
            'MerchantID' => $this->merchantID,
            'MerchantTradeNo' => '',
            'MerchantTradeDate' => date('Y/m/d H:i:s'),
            'PaymentType' => 'aio',
            'TotalAmount' => 0,
            'TradeDesc' => '',
            'ItemName' => '',
            'ReturnURL' => '',
            'ChoosePayment' => $this->choosePayment->value,
            'EncryptType' => $this->encryptType->value,
        ];
    }

    /**
     * 設定特店編號。
     *
     * @param string $id 特店編號
     * @return static
     */
    public function setMerchantID(string $id): static
    {
        $this->merchantID = $id;
        $this->content['MerchantID'] = $id;

        return $this;
    }

    /**
     * 取得特店編號。
     *
     * @return string
     */
    public function getMerchantID(): string
    {
        return $this->merchantID;
    }

    /**
     * 設定 HashKey。
     *
     * @param string $key HashKey
     * @return static
     */
    public function setHashKey(string $key): static
    {
        $this->hashKey = $key;

        return $this;
    }

    /**
     * 設定 HashIV。
     *
     * @param string $iv HashIV
     * @return static
     */
    public function setHashIV(string $iv): static
    {
        $this->hashIV = $iv;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setMerchantTradeNo(string $tradeNo): static
    {
        if (strlen($tradeNo) > self::MERCHANT_TRADE_NO_MAX_LENGTH) {
            throw PaymentException::tooLong('MerchantTradeNo', self::MERCHANT_TRADE_NO_MAX_LENGTH);
        }

        $this->content['MerchantTradeNo'] = $tradeNo;

        return $this;
    }

    /**
     * 設定交易日期時間。
     *
     * @param \DateTimeInterface|string $date 日期
     * @return static
     */
    public function setMerchantTradeDate(\DateTimeInterface|string $date): static
    {
        if ($date instanceof \DateTimeInterface) {
            $date = $date->format('Y/m/d H:i:s');
        }

        $this->content['MerchantTradeDate'] = $date;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setTotalAmount(int $amount): static
    {
        if ($amount <= 0) {
            throw PaymentException::invalid('TotalAmount', '金額必須大於 0');
        }

        $this->content['TotalAmount'] = $amount;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setTradeDesc(string $desc): static
    {
        if (strlen($desc) > self::TRADE_DESC_MAX_LENGTH) {
            throw PaymentException::tooLong('TradeDesc', self::TRADE_DESC_MAX_LENGTH);
        }

        $this->content['TradeDesc'] = $desc;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setItemName(string $name): static
    {
        if (strlen($name) > self::ITEM_NAME_MAX_LENGTH) {
            throw PaymentException::tooLong('ItemName', self::ITEM_NAME_MAX_LENGTH);
        }

        $this->content['ItemName'] = $name;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setReturnURL(string $url): static
    {
        $this->content['ReturnURL'] = $url;

        return $this;
    }

    /**
     * 設定 Client 端返回商店網址。
     *
     * @param string $url 網址
     * @return static
     */
    public function setClientBackURL(string $url): static
    {
        $this->content['ClientBackURL'] = $url;

        return $this;
    }

    /**
     * 設定 Client 端付款完成導回網址。
     *
     * @param string $url 網址
     * @return static
     */
    public function setOrderResultURL(string $url): static
    {
        $this->content['OrderResultURL'] = $url;

        return $this;
    }

    /**
     * 設定是否需要額外付款資訊。
     *
     * @param string $needInfo Y 或 N
     * @return static
     */
    public function setNeedExtraPaidInfo(string $needInfo): static
    {
        $this->content['NeedExtraPaidInfo'] = $needInfo;

        return $this;
    }

    /**
     * 設定自訂欄位。
     *
     * @param int $index 欄位索引（1-4）
     * @param string $value 欄位值
     * @return static
     */
    public function setCustomField(int $index, string $value): static
    {
        if ($index < 1 || $index > 4) {
            throw PaymentException::invalid('CustomField', '索引必須為 1-4');
        }

        $this->content["CustomField{$index}"] = $value;

        return $this;
    }

    /**
     * 設定付款方式。
     *
     * @param ChoosePayment $payment 付款方式
     * @return static
     */
    protected function setChoosePayment(ChoosePayment $payment): static
    {
        $this->choosePayment = $payment;
        $this->content['ChoosePayment'] = $payment->value;

        return $this;
    }

    /**
     * 設定付款子方式。
     *
     * @param string $subPayment 子付款方式
     * @return static
     */
    public function setChooseSubPayment(string $subPayment): static
    {
        $this->content['ChooseSubPayment'] = $subPayment;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getRequestPath(): string
    {
        return $this->requestPath;
    }

    /**
     * @inheritDoc
     */
    public function getChoosePayment(): string
    {
        return $this->choosePayment->value;
    }

    /**
     * 取得 CheckMac 編碼器。
     *
     * @return CheckMacEncoder
     */
    public function getEncoder(): CheckMacEncoder
    {
        if ($this->encoder === null) {
            $this->encoder = new CheckMacEncoder($this->hashKey, $this->hashIV, $this->encryptType);
        }

        return $this->encoder;
    }

    /**
     * 設定自訂編碼器。
     *
     * @param CheckMacEncoder $encoder 編碼器
     * @return static
     */
    public function setEncoder(CheckMacEncoder $encoder): static
    {
        $this->encoder = $encoder;

        return $this;
    }

    /**
     * 驗證內容資料。
     *
     * @throws PaymentException 當驗證失敗時
     */
    abstract protected function validation(): void;

    /**
     * 取得 Payload（含 CheckMacValue）。
     *
     * @return array<string, mixed>
     */
    public function getPayload(): array
    {
        $this->validation();

        // 同步 MerchantID
        $this->content['MerchantID'] = $this->merchantID;

        return $this->content;
    }

    /**
     * 取得已加上 CheckMacValue 的內容。
     *
     * @return array<string, mixed>
     */
    public function getContent(): array
    {
        $payload = $this->getPayload();
        $encoder = $this->getEncoder();

        return $encoder->encodePayload($payload);
    }

    /**
     * 驗證基礎參數。
     *
     * @throws PaymentException 當驗證失敗時
     */
    protected function validatorBaseParam(): void
    {
        if (empty($this->merchantID)) {
            throw PaymentException::required('MerchantID');
        }

        if (empty($this->content['MerchantTradeNo'])) {
            throw PaymentException::required('MerchantTradeNo');
        }

        if (empty($this->content['TotalAmount']) || $this->content['TotalAmount'] <= 0) {
            throw PaymentException::required('TotalAmount');
        }

        if (empty($this->content['TradeDesc'])) {
            throw PaymentException::required('TradeDesc');
        }

        if (empty($this->content['ItemName'])) {
            throw PaymentException::required('ItemName');
        }

        if (empty($this->content['ReturnURL'])) {
            throw PaymentException::required('ReturnURL');
        }
    }
}
