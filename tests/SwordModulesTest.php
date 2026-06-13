<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\BlockType;
use rk\PhpSword\CompressType;
use rk\PhpSword\SwordBible;
use rk\PhpSword\SwordModules;

use function rk\PhpSword\getPlatformPath;

/**
 * Ported from PySword tests/test_swordModules.py.
 */
final class SwordModulesTest extends TestCase
{
    private const TEST_RESOURCE_FOLDER = __DIR__ . '/resources';

    public function testParseModulesFolder(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER);
        $modsMetadata = $modules->parseModules();

        $moduleList = ['ChiPinyin', 'FinPR', 'BSV', 'ASV', 'OSHB', 'SpaRV1909'];
        foreach ($moduleList as $moduleName) {
            if ($moduleName === 'ChiPinyin' || $moduleName === 'BSV') {
                if (!array_key_exists($moduleName, $modsMetadata)) {
                    continue;
                }
            } else {
                $this->assertArrayHasKey($moduleName, $modsMetadata);
            }
        }

        $this->assertSame('Finnish Pyhä Raamattu (1933/1938)', $modsMetadata['FinPR']['description']);
        if (array_key_exists('BSV', $modsMetadata)) {
            $this->assertSame('The Bond Slave Version Bible', $modsMetadata['BSV']['description']);
        }
        $this->assertSame('American Standard Version (1901)', $modsMetadata['ASV']['description']);
        $this->assertSame('Open Scriptures Hebrew Bible', $modsMetadata['OSHB']['description']);
    }

    public function testParseModulesZip(): void
    {
        $modules = new SwordModules(self::TEST_RESOURCE_FOLDER . '/FinPR.zip');
        $modsMetadata = $modules->parseModules();

        $this->assertCount(1, $modsMetadata);
        $this->assertArrayHasKey('FinPR', $modsMetadata);
        $this->assertSame('Finnish Pyhä Raamattu (1933/1938)', $modsMetadata['FinPR']['description']);
    }

    public function testMultiplePaths(): void
    {
        $finpr = self::TEST_RESOURCE_FOLDER . '/FinPR.zip';
        $modules = new SwordModules([self::TEST_RESOURCE_FOLDER, $finpr]);
        $modsMetadata = $modules->parseModules();

        $moduleList = ['ChiPinyin', 'FinPR', 'BSV', 'ASV', 'OSHB', 'SpaRV1909'];
        foreach ($moduleList as $moduleName) {
            if (($moduleName === 'ChiPinyin' || $moduleName === 'BSV') && !array_key_exists($moduleName, $modsMetadata)) {
                continue;
            }
            $this->assertArrayHasKey($moduleName, $modsMetadata);
        }

        if (array_key_exists('BSV', $modules->modulePaths)) {
            $this->assertSame(self::TEST_RESOURCE_FOLDER, $modules->modulePaths['BSV']);
        }
        $this->assertNotSame(self::TEST_RESOURCE_FOLDER, $modules->modulePaths['FinPR']);
    }

    public function testPlatformPaths(): void
    {
        $modules = new SwordModules();

        $this->assertCount(1, $modules->swordPaths);
        $this->assertSame(getPlatformPath(), $modules->swordPaths[0]);
    }

    public function testGetBibleFromModule(): void
    {
        $modules = $this->getMockBuilder(SwordModules::class)
            ->onlyMethods(['createBible'])
            ->setConstructorArgs(['test_sword_path'])
            ->getMock();

        $modules->modules = ['test_key' => ['datapath' => 'test_path', 'moddrv' => 'test_mod_type']];
        $modules->modulePaths = ['test_key' => 'test_sword_path'];

        $expectedPath = 'test_sword_path' . DIRECTORY_SEPARATOR . 'test_path';
        $bible = $this->createMock(SwordBible::class);
        $modules->expects($this->once())
            ->method('createBible')
            ->with(
                $expectedPath,
                'test_mod_type',
                'kjv',
                null,
                null,
                BlockType::BOOK->value,
                CompressType::ZIP->value,
                null,
            )
            ->willReturn($bible);

        $result = $modules->getBibleFromModule('test_key');

        $this->assertSame($bible, $result);
    }
}
