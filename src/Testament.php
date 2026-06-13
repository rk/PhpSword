<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Testament file handle manager stub.
 *
 * Ported from PySword pysword/bible.py Testament.
 */
class Testament
{
    public function __construct(
        public readonly string $name,
        array $files = [],
    ) {
        throw new \BadMethodCallException(sprintf('Phase 2: testament=%s, files=%d', $name, count($files)));
    }
}
