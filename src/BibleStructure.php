<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Bible structure ported from PySword pysword/books.py BibleStructure.
 */
class BibleStructure
{
    /** @var array<string, int>|null */
    private ?array $bookOffsets = null;

    /** @var array<string, list<BookStructure>> */
    private array $books;

    /**
     * @param list<string> $testaments
     */
    public function __construct(string $versification, array $testaments = ['ot', 'nt'])
    {
        $canons = Canons::all();
        if (!array_key_exists($versification, $canons)) {
            throw new \ValueError(sprintf('The versification "%s" is unknown!', $versification));
        }

        $canon = $canons[$versification];
        $this->books = [];
        foreach ($testaments as $testament) {
            $this->books[$testament] = [];
            foreach ($canon[$testament] as $book) {
                $this->books[$testament][] = new BookStructure(...$book);
            }
        }
    }

    /**
     * @return array<string, list<BookStructure>>
     */
    public function getBooks(): array
    {
        return $this->books;
    }

    public function bookOffset(string $bookName): int
    {
        if ($this->bookOffsets === null) {
            $this->updateBookOffsets();
        }

        return $this->bookOffsets[$bookName];
    }

    /**
     * @return array{0: string, 1: BookStructure}
     */
    public function findBook(string $name): array
    {
        $name = strtolower($name);
        foreach ($this->books as $testament => $books) {
            foreach ($books as $book) {
                if ($book->nameMatches($name)) {
                    return [$testament, $book];
                }
            }
        }

        throw new \ValueError(sprintf('Book name "%s" does not exist in BibleStructure.', $name));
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
        if ($books === null) {
            $books = [];
            foreach ($this->books as $section => $sectionBooks) {
                foreach ($sectionBooks as $book) {
                    $books[] = $book->name;
                }
            }
        } elseif (is_string($books)) {
            $books = [$books];
        }

        $refs = [];
        foreach ($books as $bookName) {
            [$testament, $book] = $this->findBook($bookName);
            if (!array_key_exists($testament, $refs)) {
                $refs[$testament] = [];
            }
            $refs[$testament] = array_merge(
                $refs[$testament],
                $book->getIndicies(chapters: $chapters, verses: $verses, offset: $this->bookOffset($book->name)),
            );
        }

        return $refs;
    }

    private function updateBookOffsets(): void
    {
        $this->bookOffsets = [];
        foreach ($this->books as $books) {
            $idx = 2;
            foreach ($books as $book) {
                $this->bookOffsets[$book->name] = $idx;
                $idx += $book->getSize();
            }
        }
    }
}
