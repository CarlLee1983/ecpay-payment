<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * 付款方式子類型列舉。
 */
enum PaymentMethod: string
{
    // ATM 銀行代碼
    case ATM_BOT = 'BOT';       // 台灣銀行
    case ATM_CHINATRUST = 'CHINATRUST'; // 中國信託
    case ATM_FIRST = 'FIRST';   // 第一銀行
    case ATM_LAND = 'LAND';     // 土地銀行
    case ATM_TACHONG = 'TACHONG'; // 大眾銀行
    case ATM_PANHSIN = 'PANHSIN'; // 板信銀行

    // CVS 超商代碼
    case CVS_CVS = 'CVS';       // 超商代碼
    case CVS_OK = 'OK';         // OK 超商
    case CVS_FAMILY = 'FAMILY'; // 全家
    case CVS_HILIFE = 'HILIFE'; // 萊爾富
    case CVS_IBON = 'IBON';     // 7-11 ibon

    // 信用卡分期
    case CREDIT_3 = '3';    // 3 期
    case CREDIT_6 = '6';    // 6 期
    case CREDIT_12 = '12';  // 12 期
    case CREDIT_18 = '18';  // 18 期
    case CREDIT_24 = '24';  // 24 期
    case CREDIT_30 = '30';  // 30 期
}
