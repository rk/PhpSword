<?php

declare(strict_types=1);

/**
 * PHPStan bootstrap for optional PHP extensions not always loaded in CI.
 */
if (!function_exists('xzdecompress')) {
    /**
     * @return string|false
     */
    function xzdecompress(string $data): string|false
    {
        return false;
    }
}
