<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * OSIS tag cleaner ported from PySword pysword/cleaner.py OSISCleaner.
 */
class OSISCleaner extends Cleaner
{
    /** @var list<string> */
    private array $removeTagsRegexes = [];

    public function __construct()
    {
        $removeContentTagnames = [
            'note', 'milestone', 'title', 'abbr', 'catchWord', 'index', 'rdg',
            'rdgGroup', 'figure',
        ];
        foreach ($removeContentTagnames as $tagName) {
            $this->removeTagsRegexes[] = '/<' . $tagName . '.*?' . $tagName . '>/i';
            $this->removeTagsRegexes[] = '/<' . $tagName . '[^<]*\/>/i';
        }

        $keepContentTagnames = [
            'p', 'l', 'lg', 'q', 'a', 'w', 'divineName', 'foreign', 'hi', 'inscription',
            'mentioned', 'name', 'reference', 'seg', 'transChange', 'salute', 'signed',
            'closer', 'speech', 'speaker', 'list', 'item', 'table', 'head', 'row', 'cell',
            'caption', 'chapter', 'div',
        ];
        foreach ($keepContentTagnames as $tagName) {
            $this->removeTagsRegexes[] = '/<' . $tagName . '.*?>/i';
            $this->removeTagsRegexes[] = '/<\/' . $tagName . '>/i';
            $this->removeTagsRegexes[] = '/<' . $tagName . '[^<]*\/>/i';
        }
    }

    public function clean(string $text): string
    {
        $text = (string) preg_replace('/(<[^>]+type="x-br"[^>]+\>)/', '$1 ', $text);
        foreach ($this->removeTagsRegexes as $regex) {
            $text = (string) preg_replace($regex, '', $text);
        }

        return $text;
    }
}
