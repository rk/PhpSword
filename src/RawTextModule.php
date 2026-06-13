<?php

declare(strict_types=1);

namespace rk\PhpSword;

class RawTextModule extends SwordBible
{
    protected function initializeModuleDefaults(): void
    {
        $this->verseRecordFormat = 'Vv';
        $this->verseRecordSize = 6;
    }

    protected function loadTestament(string $testamentName): void
    {
        $baseFilePath = $this->modulePath . DIRECTORY_SEPARATOR . '%s%s';
        try {
            $this->testaments[$testamentName] = new Testament($testamentName, [
                'v2l_name' => sprintf($baseFilePath, $testamentName, '.vss'),
                'text_name' => sprintf($baseFilePath, $testamentName, ''),
            ]);
        } catch (\RuntimeException) {
        }
    }

    protected function textForIndex(string $testament, int $index): ?string
    {
        $testamentObj = $this->testaments[$testament];
        if (($this->verseRecordSize * ($index + 1)) > $testamentObj->v2l_size) {
            return '';
        }

        $verseToLoc = $testamentObj->v2l_name;
        $text = $testamentObj->text_name;
        fseek($verseToLoc, $this->verseRecordSize * $index);
        $record = fread($verseToLoc, $this->verseRecordSize);
        if ($record === false || strlen($record) < $this->verseRecordSize) {
            return '';
        }

        $unpacked = unpack('Vstart/Vlen', $record);
        if ($unpacked === false) {
            return '';
        }
        $verseStart = $unpacked['start'];
        $verseLen = $unpacked['len'];

        if (($verseStart + $verseLen) > $testamentObj->text_size) {
            return '';
        }

        fseek($text, $verseStart);
        $retText = fread($text, $verseLen);
        if ($retText === false) {
            return '';
        }

        if ($this->sapphireDecryptor !== null) {
            $retText = $this->sapphireDecryptor->decryptBytes($retText);
        }

        return $this->decodeBytes($retText);
    }
}
