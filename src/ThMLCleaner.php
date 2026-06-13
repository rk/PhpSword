<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * ThML tag cleaner ported from PySword pysword/cleaner.py ThMLCleaner.
 */
class ThMLCleaner extends Cleaner
{
    /** @var list<string> */
    private array $removeContentRegexes = [
        '/<scripRef.*?>.*?<\/scripRef>/',
        '/<scripCom.*?>.*?<\/scripCom>/',
        '/<.*?>/',
    ];

    public function clean(string $text): string
    {
        foreach ($this->removeContentRegexes as $regex) {
            $text = (string) preg_replace($regex, '', $text);
        }

        return $text;
    }
}
