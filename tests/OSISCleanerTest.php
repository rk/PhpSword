<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\Phase2Skipped;

/**
 * Ported from PySword tests/test_OSISCleaner.py.
 */
final class OSISCleanerTest extends TestCase
{
    use Phase2Skipped;

    public function testBrxTypeTags(): void
    {
        $this->skipUntilPhase2();
    }
}
