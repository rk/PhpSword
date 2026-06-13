<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\BibleStructure;

/**
 * Ported from PySword tests/test_bibleStructure.py.
 */
final class BibleStructureTest extends TestCase
{
    public function testInitInvalidVersification(): void
    {
        $this->expectException(\ValueError::class);
        new BibleStructure('does_not_exists');
    }

    public function testRefToIndicies(): void
    {
        $bibleStructure = new class ('kjv') extends BibleStructure {
            public int $findBookCallCount = 0;

            public function findBook(string $name): array
            {
                ++$this->findBookCallCount;

                return ['mocked_testament', new \rk\PhpSword\BookStructure('mock', 'mock', 'mock', [1])];
            }

            public function bookOffset(string $bookName): int
            {
                return 0;
            }
        };

        $bibleStructure->refToIndicies('test');
        $bibleStructure->refToIndicies('test');

        $this->assertSame(2, $bibleStructure->findBookCallCount);
    }
}
