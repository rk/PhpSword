<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\BookStructure;

/**
 * Ported from PySword tests/test_bookStructure.py.
 */
final class BookStructureTest extends TestCase
{
    public function testGetIndiciesInvalidChapter(): void
    {
        $structure = new BookStructure('test name', 'test osis name', 'test abbr', [31, 25, 24, 26]);

        $this->expectException(\ValueError::class);
        $structure->getIndicies(5, 1);
    }

    public function testGetIndiciesInvalidVerse(): void
    {
        $structure = new BookStructure('test name', 'test osis name', 'test abbr', [31, 25, 24, 26]);

        $this->expectException(\ValueError::class);
        $structure->getIndicies(3, 25);
    }
}
