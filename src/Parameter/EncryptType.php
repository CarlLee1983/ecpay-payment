<?php

declare(strict_types=1);

namespace CarlLee\EcPayPayment\Parameter;

/**
 * CheckMacValue 加密類型列舉。
 */
enum EncryptType: int
{
    /**
     * MD5（已棄用，僅為向下相容保留）。
     */
    case MD5 = 0;

    /**
     * SHA256（建議使用）。
     */
    case SHA256 = 1;
}
