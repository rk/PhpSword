<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Sapphire;

/**
 * Ported from PySword tests/test_sapphire.py.
 */
final class SapphireTest extends TestCase
{
    public function testSapphireEncryptAndDecrypt(): void
    {
        $cipherkey = 'qwerty';
        $text = 'pysword';
        $sap = new Sapphire($cipherkey);

        $encrypted = [];
        foreach (array_values(unpack('C*', $text)) as $byte) {
            $encrypted[] = $sap->encrypt($byte);
        }

        $this->assertSame([95, 56, 27, 126, 46, 13, 112], $encrypted);

        $sap->reset();

        $decrypted = [];
        foreach ($encrypted as $byte) {
            $decrypted[] = $sap->decrypt($byte);
        }
        $decryptedData = pack('C*', ...$decrypted);

        $this->assertSame($text, $decryptedData);
    }
}
