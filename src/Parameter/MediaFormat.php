<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * 對帳檔格式列舉。
 */
enum MediaFormat: int
{
    /**
     * 舊版格式（預設）。
     */
    case OLD = 0;

    /**
     * 新版格式。
     */
    case NEW = 1;
}
