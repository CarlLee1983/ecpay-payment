<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * 信用卡操作類型列舉。
 */
enum ActionType: string
{
    /**
     * 關帳（請款）。
     */
    case CAPTURE = 'C';

    /**
     * 退刷（退款）。
     */
    case REFUND = 'R';

    /**
     * 取消授權（放棄）。
     */
    case CANCEL = 'E';

    /**
     * 放棄（同取消授權）。
     */
    case ABANDON = 'N';
}
