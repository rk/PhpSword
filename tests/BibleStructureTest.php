<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\Phase2Skipped;

/**
 * Ported from PySword tests/test_bibleStructure.py.
 */
final class BibleStructureTest extends TestCase
{
    use Phase2Skipped;

    public function testInitInvalidVersification(): void
    {
        $this->skipUntilPhase2();
    }

    public function testRefToIndicies(): void
    {
        $this->skipUntilPhase2();
    }
}
