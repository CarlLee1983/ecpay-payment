<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * 定期定額週期類型列舉。
 */
enum PeriodType: string
{
    /**
     * 以年為週期。
     */
    case YEAR = 'Y';

    /**
     * 以月為週期。
     */
    case MONTH = 'M';

    /**
     * 以日為週期。
     */
    case DAY = 'D';
}
