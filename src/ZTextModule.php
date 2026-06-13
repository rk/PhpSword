<?php

declare(strict_types=1);

namespace rk\PhpSword;

class ZTextModule extends SwordBible
{
    protected function initializeModuleDefaults(): void
    {
        $this->verseRecordFormat = 'VVv';
        $this->verseRecordSize = 10;
    }

    protected function loadTestament(string $testamentName): void
    {
        $fileExtFirst = BlockType::getFileExtFirstLetter($this->blockType);
        $baseFilePath = $this->modulePath . DIRECTORY_SEPARATOR . '%s.%sz%s';
        try {
            $this->testaments[$testamentName] = new Testament($testamentName, [
                'v2b_name' => sprintf($baseFilePath, $testamentName, $fileExtFirst, 'v'),
                'b2l_name' => sprintf($baseFilePath, $testamentName, $fileExtFirst, 's'),
                'text_name' => sprintf($baseFilePath, $testamentName, $fileExtFirst, 'z'),
            ]);
        } catch (\RuntimeException) {
        }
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

        $unpacked = unpack('Vstart/Vlen/vverse', $record);
        if ($unpacked === false) {
            return '';
        }
        $bufNum = $unpacked['start'];
        $verseStart = $unpacked['len'];
        $verseLen = $unpacked['verse'];
        $decompressedText = $this->decompressedText($testament, $bufNum);

        return $this->decodeBytes(substr($decompressedText, $verseStart, $verseLen));
    }

    protected function decompressedText(string $testament, int $bufNum): string
    {
        $testamentObj = $this->testaments[$testament];
        if ((($bufNum + 1) * 12) > $testamentObj->b2l_size) {
            return '';
        }

        $bufToLoc = $testamentObj->b2l_name;
        $text = $testamentObj->text_name;
        fseek($bufToLoc, $bufNum * 12);
        $record = fread($bufToLoc, 12);
        if ($record === false || strlen($record) < 12) {
            return '';
        }

        $unpacked = unpack('Voffset/Vsize/Vucsize', $record);
        if ($unpacked === false) {
            return '';
        }
        $offset = $unpacked['offset'];
        $size = $unpacked['size'];

        if (($offset + $size) > $testamentObj->text_size) {
            return '';
        }

        fseek($text, $offset);
        $compressedData = fread($text, $size);
        if ($compressedData === false) {
            return '';
        }

        if ($this->sapphireDecryptor !== null) {
            $compressedData = $this->sapphireDecryptor->decryptBytes($compressedData);
        }

        return $this->decompress($compressedData);
    }
}
