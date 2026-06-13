<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\SwordModules;
use rk\PhpSword\Tests\Support\Phase2Skipped;

use function rk\PhpSword\getPlatformPath;

/**
 * Ported from PySword tests/test_swordModules.py.
 */
final class SwordModulesTest extends TestCase
{
    use Phase2Skipped;

    private const TEST_RESOURCE_FOLDER = __DIR__ . '/resources';

    public function testParseModulesFolder(): void
    {
        $this->assertDirectoryExists(self::TEST_RESOURCE_FOLDER);
        $this->skipUntilPhase2();
    }

    public function testParseModulesZip(): void
    {
        $this->skipUntilPhase2();
    }

    public function testMultiplePaths(): void
    {
        $this->skipUntilPhase2();
    }

    public function testPlatformPaths(): void
    {
        $modules = new SwordModules();

        $this->assertCount(1, $modules->swordPaths);
        $this->assertSame(getPlatformPath(), $modules->swordPaths[0]);
    }

    public function testGetBibleFromModule(): void
    {
        $this->skipUntilPhase2();
    }
}
