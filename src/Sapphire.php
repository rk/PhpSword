<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Sapphire II stream cipher stub.
 *
 * Ported from PySword pysword/sapphire.py.
 */
class Sapphire
{
    public function __construct(string $key)
    {
        throw new \BadMethodCallException(sprintf('Phase 2: key length=%d', strlen($key)));
    }

    public function encrypt(int $byte): int
    {
        throw new \BadMethodCallException('Phase 2');
    }

    public function decrypt(int $byte): int
    {
        throw new \BadMethodCallException('Phase 2');
    }

    public function reset(): void
    {
        throw new \BadMethodCallException('Phase 2');
    }
}
