<?php

declare(strict_types=1);

namespace rk\PhpSword;

use function rk\PhpSword\pathLikeToStr;

/**
 * SWORD Bible reader ported from PySword pysword/bible.py SwordBible.
 */
abstract class SwordBible
{
    protected ?string $encoding = null;
    protected string $modulePath = '';
    protected SwordModuleType|string|null $moduleType = null;
    protected BlockType $blockType = BlockType::BOOK;
    protected CompressType $compressType = CompressType::ZIP;
    protected string $verseRecordFormat = '';
    protected int $verseRecordSize = 0;

    /** @var array<string, Testament> */
    protected array $testaments = [];

    protected ?Cleaner $cleaner = null;
    protected ?BibleStructure $structure = null;
    protected ?Sapphire $sapphireDecryptor = null;

    public static function create(
        string $modulePath,
        SwordModuleType|string|null $moduleType = null,
        string $versification = 'kjv',
        ?string $encoding = null,
        ?string $sourceType = null,
        BlockType|string $blockType = BlockType::BOOK,
        CompressType|string $compressType = CompressType::ZIP,
        ?string $cipherKey = null,
    ): self {
        $resolvedType = self::resolveModuleType($moduleType);

        $instance = match ($resolvedType) {
            SwordModuleType::RAWTEXT => new RawTextModule($modulePath, $moduleType, $versification, $encoding, $sourceType, $blockType, $compressType, $cipherKey),
            SwordModuleType::RAWTEXT4 => new RawTextModule4($modulePath, $moduleType, $versification, $encoding, $sourceType, $blockType, $compressType, $cipherKey),
            SwordModuleType::ZTEXT => new ZTextModule($modulePath, $moduleType, $versification, $encoding, $sourceType, $blockType, $compressType, $cipherKey),
            SwordModuleType::ZTEXT4 => new ZTextModule4($modulePath, $moduleType, $versification, $encoding, $sourceType, $blockType, $compressType, $cipherKey),
        };

        return $instance;
    }

    public function __construct(
        string $modulePath,
        SwordModuleType|string|null $moduleType = null,
        string $versification = 'kjv',
        ?string $encoding = null,
        ?string $sourceType = 'OSIS',
        BlockType|string $blockType = BlockType::BOOK,
        CompressType|string $compressType = CompressType::ZIP,
        ?string $cipherKey = null,
    ) {
        $this->encoding = $encoding;
        $this->moduleType = $moduleType;
        $this->blockType = self::resolveBlockType($blockType);
        $this->compressType = self::resolveCompressType($compressType);
        $this->initializeModuleDefaults();
        $this->setup($modulePath, $versification, $sourceType, $cipherKey);
    }

    protected function initializeModuleDefaults(): void
    {
    }

    protected function setup(
        string $modulePath,
        string $versification,
        ?string $sourceType,
        ?string $cipherKey,
    ): void {
        try {
            $this->modulePath = pathLikeToStr($modulePath);
        } catch (\TypeError $e) {
            throw new \TypeError('`module_path` should be a string, SplFileInfo, or Stringable object.');
        }

        $this->testaments = [];
        $this->loadTestament('ot');
        $this->loadTestament('nt');
        if ($this->testaments === []) {
            throw new \RuntimeException('Could not open OT or NT for module');
        }

        $sourceTypeUpper = $sourceType !== null ? strtoupper($sourceType) : '';
        $this->cleaner = match ($sourceTypeUpper) {
            'THML' => new ThMLCleaner(),
            'GBF' => new GBFCleaner(),
            default => new OSISCleaner(),
        };

        $this->structure = new BibleStructure($versification, array_keys($this->testaments));
        $this->sapphireDecryptor = $cipherKey !== null && $cipherKey !== '' ? new Sapphire($cipherKey) : null;
    }

    public function decodeBytes(string $byteData): string
    {
        if ($this->encoding === null) {
            if (mb_check_encoding($byteData, 'UTF-8')) {
                return $byteData;
            }
            $this->encoding = 'cp1252';
        }

        $result = @iconv($this->encoding, 'UTF-8//IGNORE', $byteData);
        if ($result === false) {
            return mb_convert_encoding($byteData, 'UTF-8', $this->encoding);
        }

        return $result;
    }

    /**
     * @param string|list<string>|null $books
     * @param int|list<int>|null $chapters
     * @param int|list<int>|null $verses
     *
     * @return \Generator<string>
     */
    public function getIter(
        string|array|null $books = null,
        int|array|null $chapters = null,
        int|array|null $verses = null,
        bool $clean = true,
    ): \Generator {
        $indices = $this->structure->refToIndicies(books: $books, chapters: $chapters, verses: $verses);

        foreach ($indices as $testament => $idxs) {
            foreach ($idxs as $idx) {
                $text = $this->textForIndex($testament, $idx);
                if ($text === null || $text === '') {
                    continue;
                }
                if ($clean && $this->cleaner !== null && str_contains($text, '<')) {
                    $text = $this->cleaner->clean($text);
                }
                yield $text;
            }
        }
    }

    /**
     * @param string|list<string>|null $books
     * @param int|list<int>|null $chapters
     * @param int|list<int>|null $verses
     */
    public function get(
        string|array|null $books = null,
        int|array|null $chapters = null,
        int|array|null $verses = null,
        bool $clean = true,
        string $join = "\n",
    ): string {
        return implode($join, iterator_to_array($this->getIter($books, $chapters, $verses, $clean)));
    }

    public function getStructure(): BibleStructure
    {
        return $this->structure;
    }

    abstract protected function loadTestament(string $testamentName): void;

    abstract protected function textForIndex(string $testament, int $index): ?string;

    private static function resolveModuleType(SwordModuleType|string|null $moduleType): SwordModuleType
    {
        if ($moduleType === null) {
            return SwordModuleType::ZTEXT;
        }

        if ($moduleType instanceof SwordModuleType) {
            return $moduleType;
        }

        $resolved = SwordModuleType::tryFrom(strtolower($moduleType));
        if ($resolved === null) {
            throw new \ValueError(sprintf('ModDrv/module_type "%s" is not supported.', $moduleType));
        }

        return $resolved;
    }

    private static function resolveBlockType(BlockType|string $blockType): BlockType
    {
        if ($blockType instanceof BlockType) {
            return $blockType;
        }

        return BlockType::from(strtoupper($blockType));
    }

    private static function resolveCompressType(CompressType|string $compressType): CompressType
    {
        if ($compressType instanceof CompressType) {
            return $compressType;
        }

        return CompressType::from(strtoupper($compressType));
    }

    protected function decompress(string $compressedData): string
    {
        return match ($this->compressType) {
            CompressType::ZIP => $this->decompressZip($compressedData),
            CompressType::BZIP2 => $this->decompressBzip2($compressedData),
            CompressType::XZ => $this->decompressXz($compressedData),
            CompressType::LZSS => throw new \BadMethodCallException('LZSS compressed modules is not yet supported'),
        };
    }

    private function decompressZip(string $compressedData): string
    {
        $result = @gzuncompress($compressedData);
        if ($result === false) {
            $result = @zlib_decode($compressedData);
        }

        return $result === false ? '' : $result;
    }

    private function decompressBzip2(string $compressedData): string
    {
        $result = @bzdecompress($compressedData);

        return is_string($result) ? $result : '';
    }

    private function decompressXz(string $compressedData): string
    {
        if (!function_exists('xzdecompress')) {
            return '';
        }

        $result = @xzdecompress($compressedData);

        return is_string($result) ? $result : '';
    }
}
