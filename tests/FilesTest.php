<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\Phase2Skipped;

/**
 * Ported from PySword tests/test_files.py with an additional KJV test.
 *
 * @group requires-bibles
 */
#[Group('requires-bibles')]
final class FilesTest extends TestCase
{
    use Phase2Skipped;

    private const TEST_RESOURCE_FOLDER = __DIR__ . '/resources';

    public function testLoadFinprZip(): void
    {
        $this->assertDirectoryExists(self::TEST_RESOURCE_FOLDER);
        $this->skipUntilPhase2();
    }

    public function testLoadChipinyinZip(): void
    {
        $this->skipUntilPhase2();
    }

    public function testLoadBsvZip(): void
    {
        $this->skipUntilPhase2();
    }

    public function testLoadAsvZip(): void
    {
        $this->skipUntilPhase2();
    }

    public function testLoadOshbZip(): void
    {
        $this->skipUntilPhase2();
    }

    public function testLoadSparv1909Zip(): void
    {
        $this->skipUntilPhase2();
    }

    /**
     * Additional integration test beyond upstream PySword coverage.
     *
     * Expected KJV text for John 3:16 will be verified in Phase 2.
     */
    public function testLoadKjvZip(): void
    {
        $this->skipUntilPhase2();
    }
}
