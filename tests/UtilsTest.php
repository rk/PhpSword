<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\SwordModuleType;

use function rk\PhpSword\pathLikeToStr;

/**
 * Ported from PySword tests/test_utils.py (Python 2 cases omitted).
 */
final class UtilsTest extends TestCase
{
    public function testPathLikeObject(): void
    {
        $pathLikeObject = new class('test' . DIRECTORY_SEPARATOR . 'path') implements \Stringable {
            public function __construct(private string $path)
            {
            }

            public function __toString(): string
            {
                return $this->path;
            }
        };

        $result = pathLikeToStr($pathLikeObject);

        $this->assertSame('test' . DIRECTORY_SEPARATOR . 'path', $result);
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
        $this->markTestSkipped('Python 2 unicode-only test; not applicable in PHP.');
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
