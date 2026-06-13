<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\SwordModuleType;

/**
 * Structural smoke tests that do not require Phase 2 implementation.
 */
final class AutoloadTest extends TestCase
{
    public function testSwordModuleTypeValuesExist(): void
    {
        $this->assertSame('ztext', SwordModuleType::ZTEXT->value);
        $this->assertSame('rawtext', SwordModuleType::RAWTEXT->value);
        $this->assertSame('rawtext4', SwordModuleType::RAWTEXT4->value);
        $this->assertSame('ztext4', SwordModuleType::ZTEXT4->value);
    }

    public function testStubClassesAutoload(): void
    {
        $this->assertTrue(class_exists(\rk\PhpSword\SwordBible::class));
        $this->assertTrue(class_exists(\rk\PhpSword\SwordModules::class));
        $this->assertTrue(class_exists(\rk\PhpSword\BibleStructure::class));
    }
}
