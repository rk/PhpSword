<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\OSISCleaner;

/**
 * Ported from PySword tests/test_OSISCleaner.py.
 */
final class OSISCleanerTest extends TestCase
{
    public function testBrxTypeTags(): void
    {
        $text = 'the way of sinners, nor ';
        $cleaner = new OSISCleaner();

        $output = $cleaner->clean($text);

        $this->assertSame('the way of sinners, nor ', $output);
    }
}
