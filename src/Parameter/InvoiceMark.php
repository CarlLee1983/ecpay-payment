<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * 電子發票開立註記列舉。
 */
enum InvoiceMark: string
{
    /**
     * 需要開立電子發票。
     */
    case YES = 'Y';

    /**
     * 不需要開立電子發票。
     */
    case NO = 'N';
}
