<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\Phase2Skipped;

use function rk\PhpSword\pathLikeToStr;

/**
 * Ported from PySword tests/test_utils.py (Python 2 cases omitted).
 */
final class UtilsTest extends TestCase
{
    use Phase2Skipped;

    public function testPathLikeObject(): void
    {
        $this->skipUntilPhase2();
    }

    public function testPathObject(): void
    {
        $pathObject = new \SplFileInfo('test' . DIRECTORY_SEPARATOR . 'path');

        $result = pathLikeToStr($pathObject);

        $this->assertSame('test' . DIRECTORY_SEPARATOR . 'path', $result);
    }

    public function testStrObject(): void
    {
        $strObject = 'test' . DIRECTORY_SEPARATOR . 'path';

        $result = pathLikeToStr($strObject);

        $this->assertSame($strObject, $result);
    }

    public function testUnicodeObject(): void
    {
        $this->skipUntilPhase2();
    }

    public function testInvalidType(): void
    {
        $unsupportedTypes = [null, false, true, 0, 1, 3, [], [], []];

        foreach ($unsupportedTypes as $unsupportedObject) {
            try {
                pathLikeToStr($unsupportedObject);
                $this->fail('Expected TypeError was not thrown.');
            } catch (\TypeError) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
