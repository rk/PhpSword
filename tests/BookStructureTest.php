<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\Phase2Skipped;

/**
 * Ported from PySword tests/test_bookStructure.py.
 */
final class BookStructureTest extends TestCase
{
    use Phase2Skipped;

    public function testGetIndiciesInvalidChapter(): void
    {
        $this->skipUntilPhase2();
    }

    public function testGetIndiciesInvalidVerse(): void
    {
        $this->skipUntilPhase2();
    }
}
