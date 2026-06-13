<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\RawTextModule;
use rk\PhpSword\RawTextModule4;
use rk\PhpSword\SwordBible;
use rk\PhpSword\SwordModuleType;
use rk\PhpSword\Tests\Support\Phase2Skipped;
use rk\PhpSword\ZTextModule;
use rk\PhpSword\ZTextModule4;

/**
 * Ported from PySword tests/test_swordBible.py.
 */
final class SwordBibleTest extends TestCase
{
    use Phase2Skipped;

    private const TEST_RESOURCE_FOLDER = __DIR__ . '/resources';

    public function testInitOnlyOneTestament(): void
    {
        $this->skipUntilPhase2();
    }

    public function testInit(): void
    {
        $this->assertDirectoryExists(self::TEST_RESOURCE_FOLDER);
        $this->skipUntilPhase2();
    }

    public function testInstantiationDefault(): void
    {
        $instance = SwordBible::create('path');

        $this->assertInstanceOf(ZTextModule::class, $instance);
    }

    public function testInstantiationRawText(): void
    {
        $instance = SwordBible::create('path', SwordModuleType::RAWTEXT);

        $this->assertInstanceOf(RawTextModule::class, $instance);
    }

    public function testInstantiationRawTextKeyword(): void
    {
        $instance = SwordBible::create('path', moduleType: SwordModuleType::RAWTEXT);

        $this->assertInstanceOf(RawTextModule::class, $instance);
    }

    public function testInstantiationRawText4(): void
    {
        $instance = SwordBible::create('path', SwordModuleType::RAWTEXT4);

        $this->assertInstanceOf(RawTextModule4::class, $instance);
    }

    public function testInstantiationZText(): void
    {
        $instance = SwordBible::create('path', SwordModuleType::ZTEXT);

        $this->assertInstanceOf(ZTextModule::class, $instance);
    }

    public function testInstantiationZText4(): void
    {
        $instance = SwordBible::create('path', SwordModuleType::ZTEXT4);

        $this->assertInstanceOf(ZTextModule4::class, $instance);
    }

    public function testInstantiationInvalidType(): void
    {
        $this->expectException(\ValueError::class);

        SwordBible::create('path', 'zLD');
    }

    public function testDirectInstantiationRawText(): void
    {
        $instance = new RawTextModule('path');

        $this->assertInstanceOf(RawTextModule::class, $instance);
    }

    public function testDirectInstantiationRawText4(): void
    {
        $instance = new RawTextModule4('path');

        $this->assertInstanceOf(RawTextModule4::class, $instance);
    }

    public function testDirectInstantiationZText(): void
    {
        $instance = new ZTextModule('path');

        $this->assertInstanceOf(ZTextModule::class, $instance);
    }

    public function testDirectInstantiationZText4(): void
    {
        $instance = new ZTextModule4('path');

        $this->assertInstanceOf(ZTextModule4::class, $instance);
    }

    public function testDecodeBytesUtf8(): void
    {
        $this->skipUntilPhase2();
    }

    public function testDecodeBytesIso88591(): void
    {
        $this->skipUntilPhase2();
    }

    public function testDecodeBytesSpecifiedEncoding(): void
    {
        $this->skipUntilPhase2();
    }

    public function testTestamentInstantiation(): void
    {
        $this->skipUntilPhase2();
    }

    public function testTestamentDeletion(): void
    {
        $this->skipUntilPhase2();
    }
}
