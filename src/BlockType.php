<?php

declare(strict_types=1);

namespace rk\PhpSword;

enum BlockType: string
{
    case BOOK = 'BOOK';
    case CHAPTER = 'CHAPTER';
    case VERSE = 'VERSE';

    public static function getFileExtFirstLetter(self $blockType): string
    {
        return match ($blockType) {
            self::BOOK => 'b',
            self::CHAPTER => 'c',
            self::VERSE => 'v',
        };
    }
}
