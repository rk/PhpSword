<?php

declare(strict_types=1);

namespace rk\PhpSword;

class ZTextModule4 extends ZTextModule
{
    protected function initializeModuleDefaults(): void
    {
        $this->verseRecordFormat = 'VVV';
        $this->verseRecordSize = 12;
    }

    protected function textForIndex(string $testament, int $index): ?string
    {
        $testamentObj = $this->testaments[$testament];
        if (($this->verseRecordSize * ($index + 1)) > $testamentObj->v2b_size) {
            return '';
        }

        $verseToBuf = $testamentObj->v2b_name;
        fseek($verseToBuf, $this->verseRecordSize * $index);
        $record = fread($verseToBuf, $this->verseRecordSize);
        if ($record === false || strlen($record) < $this->verseRecordSize) {
            return '';
        }

        $unpacked = unpack('Vstart/Vlen/Vverse', $record);
        if ($unpacked === false) {
            return '';
        }
        $bufNum = $unpacked['start'];
        $verseStart = $unpacked['len'];
        $verseLen = $unpacked['verse'];
        $decompressedText = $this->decompressedText($testament, $bufNum);

        return $this->decodeBytes(substr($decompressedText, $verseStart, $verseLen));
    }
}
