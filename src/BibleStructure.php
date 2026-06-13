<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Bible structure stub.
 *
 * Ported from PySword pysword/books.py BibleStructure.
 */
class BibleStructure
{
    public function __construct(string $versification, ?array $testaments = null)
    {
        $testamentCount = $testaments === null ? 0 : count($testaments);
        throw new \BadMethodCallException(sprintf('Phase 2: versification=%s, testaments=%d', $versification, $testamentCount));
    }

    /**
     * @param string|list<string>|null $books
     * @param int|list<int>|null $chapters
     * @param int|list<int>|null $verses
     *
     * @return array<string, list<int>>
     */
    public function refToIndicies(
        string|array|null $books = null,
        int|array|null $chapters = null,
        int|array|null $verses = null,
    ): array {
        throw new \BadMethodCallException('Phase 2');
    }

    public function findBook(string $book): mixed
    {
        throw new \BadMethodCallException('Phase 2');
    }
}
