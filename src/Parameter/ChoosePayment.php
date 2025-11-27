<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * 付款方式列舉。
 */
enum ChoosePayment: string
{
    /**
     * 全方位（由綠界顯示所有可用付款方式）。
     */
    case ALL = 'ALL';

    /**
     * 信用卡（含銀聯卡）。
     */
    case CREDIT = 'Credit';

    /**
     * 網路 ATM。
     */
    case WEB_ATM = 'WebATM';

    /**
     * ATM 虛擬帳號。
     */
    case ATM = 'ATM';

    /**
     * 超商代碼。
     */
    case CVS = 'CVS';

    /**
     * 超商條碼。
     */
    case BARCODE = 'BARCODE';

    /**
     * Apple Pay。
     */
    case APPLE_PAY = 'ApplePay';

    /**
     * TWQR 行動支付。
     */
    case TWQR = 'TWQR';

    /**
     * 無卡分期（BNPL）。
     */
    case BNPL = 'BNPL';

    /**
     * 微信支付。
     */
    case WECHAT = 'WECHAT';

    /**
     * 綠界 PAY。
     */
    case ECPAY_PAY = 'ECPayPay';
}
