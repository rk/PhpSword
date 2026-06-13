<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\Phase2Skipped;

/**
 * Ported from PySword tests/test_sapphire.py.
 */
final class SapphireTest extends TestCase
{
    use Phase2Skipped;

    public function testSapphireEncryptAndDecrypt(): void
    {
        $this->skipUntilPhase2();
    }
}
