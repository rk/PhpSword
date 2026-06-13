<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\RawTextModule;
use rk\PhpSword\RawTextModule4;
use rk\PhpSword\SwordBible;
use rk\PhpSword\SwordModuleType;
use rk\PhpSword\Testament;
use rk\PhpSword\ZTextModule;
use rk\PhpSword\ZTextModule4;

/**
 * Ported from PySword tests/test_swordBible.py.
 */
final class SwordBibleTest extends TestCase
{
    private const TEST_RESOURCE_FOLDER = __DIR__ . '/resources';

    public function testInitOnlyOneTestament(): void
    {
        $bible = new class ('test_path', SwordModuleType::ZTEXT, 'kjv', 'utf-8', 'OSIS') extends ZTextModule {
            protected function loadTestament(string $testamentName): void
            {
                if ($testamentName === 'ot') {
                    $this->testaments[$testamentName] = new Testament($testamentName);

                    return;
                }

                // IOError on nt is ignored by ZTextModule::loadTestament.
            }
        };

        $this->assertSame(['ot'], array_keys($bible->getStructure()->getBooks()));
    }

    public function testInit(): void
    {
        $path = self::TEST_RESOURCE_FOLDER . '/modules/texts/ztext/finpr';
        $bible = SwordBible::create($path);

        $this->assertInstanceOf(SwordBible::class, $bible);
    }

    public function testInstantiationDefault(): void
    {
        $instance = $this->createModuleWithoutSetup(ZTextModule::class, 'path');

        $this->assertInstanceOf(ZTextModule::class, $instance);
    }

    public function testInstantiationRawText(): void
    {
        $instance = $this->createModuleWithoutSetup(RawTextModule::class, 'path', SwordModuleType::RAWTEXT);

        $this->assertInstanceOf(RawTextModule::class, $instance);
    }

    public function testInstantiationRawTextKeyword(): void
    {
        $instance = $this->createModuleWithoutSetup(RawTextModule::class, 'path', SwordModuleType::RAWTEXT);

        $this->assertInstanceOf(RawTextModule::class, $instance);
    }

    public function testInstantiationRawText4(): void
    {
        $instance = $this->createModuleWithoutSetup(RawTextModule4::class, 'path', SwordModuleType::RAWTEXT4);

        $this->assertInstanceOf(RawTextModule4::class, $instance);
    }

    public function testInstantiationZText(): void
    {
        $instance = $this->createModuleWithoutSetup(ZTextModule::class, 'path', SwordModuleType::ZTEXT);

        $this->assertInstanceOf(ZTextModule::class, $instance);
    }

    public function testInstantiationZText4(): void
    {
        $instance = $this->createModuleWithoutSetup(ZTextModule4::class, 'path', SwordModuleType::ZTEXT4);

        $this->assertInstanceOf(ZTextModule4::class, $instance);
    }

    public function testInstantiationInvalidType(): void
    {
        $this->expectException(\ValueError::class);

        SwordBible::create('path', 'zLD');
    }

    public function testDirectInstantiationRawText(): void
    {
        $instance = $this->createModuleWithoutSetup(RawTextModule::class, 'path');

        $this->assertInstanceOf(RawTextModule::class, $instance);
    }

    public function testDirectInstantiationRawText4(): void
    {
        $instance = $this->createModuleWithoutSetup(RawTextModule4::class, 'path');

        $this->assertInstanceOf(RawTextModule4::class, $instance);
    }

    public function testDirectInstantiationZText(): void
    {
        $instance = $this->createModuleWithoutSetup(ZTextModule::class, 'path');

        $this->assertInstanceOf(ZTextModule::class, $instance);
    }

    public function testDirectInstantiationZText4(): void
    {
        $instance = $this->createModuleWithoutSetup(ZTextModule4::class, 'path');

        $this->assertInstanceOf(ZTextModule4::class, $instance);
    }

    public function testDecodeBytesUtf8(): void
    {
        $bibleInstance = $this->createModuleWithoutSetup(ZTextModule::class, 'module_path');
        $unicodeData = 'Finnish Pyhä Raamattu (1933/1938)';
        $byteData = $unicodeData;

        $result = $bibleInstance->decodeBytes($byteData);

        $this->assertSame($unicodeData, $result);
        $this->assertNull($this->getEncoding($bibleInstance));
    }

    public function testDecodeBytesIso88591(): void
    {
        $bibleInstance = $this->createModuleWithoutSetup(ZTextModule::class, 'module_path');
        $unicodeData = 'Finnish Pyhä Raamattu (1933/1938)';
        $byteData = mb_convert_encoding($unicodeData, 'ISO-8859-1', 'UTF-8');

        $result = $bibleInstance->decodeBytes($byteData);

        $this->assertSame($unicodeData, $result);
        $this->assertSame('cp1252', $this->getEncoding($bibleInstance));
    }

    public function testDecodeBytesSpecifiedEncoding(): void
    {
        $bibleInstance = $this->createModuleWithoutSetup(ZTextModule::class, 'module_path', encoding: 'utf-16');
        $unicodeData = 'Finnish Pyhä Raamattu (1933/1938)';
        $byteData = mb_convert_encoding($unicodeData, 'UTF-16', 'UTF-8');

        $result = $bibleInstance->decodeBytes($byteData);

        $this->assertSame($unicodeData, $result);
        $this->assertSame('utf-16', $this->getEncoding($bibleInstance));
    }

    public function testTestamentInstantiation(): void
    {
        $paths = [];
        foreach (['test_file_1', 'test_file_2', 'test_file_3'] as $key) {
            $path = tempnam(sys_get_temp_dir(), 'testament_');
            $this->assertNotFalse($path);
            file_put_contents($path, 'x');
            $paths[$key] = $path;
        }

        try {
            $instance = new Testament('nt', $paths);

            $this->assertTrue(isset($instance->test_file_1));
            $this->assertTrue(isset($instance->test_file_2));
            $this->assertTrue(isset($instance->test_file_3));
        } finally {
            foreach ($paths as $path) {
                @unlink($path);
            }
        }
    }

    public function testTestamentDeletion(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'testament_');
        $this->assertNotFalse($path);
        file_put_contents($path, 'x');

        try {
            $instance = new Testament('nt', ['test_file_1' => $path]);
            $handle = get_object_vars($instance)['test_file_1'];
            unset($instance);
            $this->assertFalse(is_resource($handle));
        } finally {
            @unlink($path);
        }
    }

    /**
     * @param class-string<SwordBible> $class
     */
    private function createModuleWithoutSetup(
        string $class,
        string $path,
        SwordModuleType|string|null $moduleType = null,
        ?string $encoding = null,
    ): SwordBible {
        return $this->getMockBuilder($class)
            ->onlyMethods(['setup'])
            ->setConstructorArgs([$path, $moduleType, 'kjv', $encoding])
            ->getMock();
    }

    private function getEncoding(SwordBible $bible): ?string
    {
        $reflection = new \ReflectionClass($bible);
        $property = $reflection->getProperty('encoding');
        $property->setAccessible(true);

        return $property->getValue($bible);
    }
}
