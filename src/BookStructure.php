<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Book structure ported from PySword pysword/books.py BookStructure.
 */
class BookStructure
{
    public readonly int $numChapters;

    /**
     * @param list<int> $chapterLengths
     */
    public function __construct(
        public readonly string $name,
        public readonly string $osisName,
        public readonly string $preferredAbbreviation,
        public readonly array $chapterLengths,
    ) {
        $this->numChapters = count($chapterLengths);
    }

    public function nameMatches(string $name): bool
    {
        $name = strtolower($name);

        return in_array($name, [
            strtolower($this->name),
            strtolower($this->osisName),
            strtolower($this->preferredAbbreviation),
        ], true);
    }

    public function chapterOffset(int $chapterIndex): int
    {
        return array_sum(array_slice($this->chapterLengths, 0, $chapterIndex)) + ($chapterIndex + 1) + 1;
    }

    /**
     * @param int|list<int>|null $chapters
     * @param int|list<int>|null $verses
     *
     * @return list<int>
     */
    public function getIndicies(int|array|null $chapters = null, int|array|null $verses = null, int $offset = 0): array
    {
        if ($chapters === null) {
            $chapters = range(1, $this->numChapters);
        } elseif (is_int($chapters)) {
            $chapters = [$chapters];
        }

        if (count($chapters) !== 1) {
            $verses = null;
        } elseif (is_int($verses)) {
            $verses = [$verses];
        }

        $refs = [];
        foreach ($chapters as $chapter) {
            if ($chapter > $this->numChapters) {
                throw new \ValueError(sprintf('Book "%s" only have %d chapters.', $this->name, $this->numChapters));
            }

            if ($verses === null) {
                $tmpVerses = range(1, $this->chapterLengths[$chapter - 1]);
            } else {
                $tmpVerses = $verses;
            }

            if ($tmpVerses[count($tmpVerses) - 1] > $this->chapterLengths[$chapter - 1]) {
                throw new \ValueError(sprintf(
                    'Book "%s", chapter %d, only have %d verses.',
                    $this->name,
                    $chapter,
                    $this->chapterLengths[$chapter - 1],
                ));
            }

            foreach ($tmpVerses as $verse) {
                $refs[] = $offset + $this->chapterOffset($chapter - 1) + $verse - 1;
            }
        }

        return $refs;
    }

    public function getSize(): int
    {
        return array_sum($this->chapterLengths) + count($this->chapterLengths) + 1;
    }
}
