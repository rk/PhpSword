<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Book structure stub.
 *
 * Ported from PySword pysword/books.py BookStructure.
 */
class BookStructure
{
    /**
     * @param list<int> $chapterLengths
     */
    public function __construct(
        public readonly string $name,
        public readonly string $osisName,
        public readonly string $preferredAbbreviation,
        public readonly array $chapterLengths,
    ) {
    }

    /**
     * @return list<int>
     */
    public function getIndicies(?int $chapter = null, ?int $verse = null, int $offset = 0): array
    {
        throw new \BadMethodCallException('Phase 2');
    }
}
