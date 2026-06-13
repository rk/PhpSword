<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * SWORD Bible reader stub and factory.
 *
 * Ported from PySword pysword/bible.py SwordBible.
 */
abstract class SwordBible
{
    protected ?string $encoding = null;
    protected string $modulePath;

    /** @var array<string, Testament> */
    protected array $testaments = [];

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
            SwordModuleType::RAWTEXT => new RawTextModule($modulePath),
            SwordModuleType::RAWTEXT4 => new RawTextModule4($modulePath),
            SwordModuleType::ZTEXT => new ZTextModule($modulePath),
            SwordModuleType::ZTEXT4 => new ZTextModule4($modulePath),
        };

        $instance->encoding = $encoding;

        return $instance;
    }

    protected function __construct(string $modulePath)
    {
        $this->modulePath = $modulePath;
    }

    protected function setup(
        string $modulePath,
        string $versification,
        ?string $sourceType,
        ?string $cipherKey,
    ): void {
        throw new \BadMethodCallException('Phase 2');
    }

    public function decodeBytes(string $byteData): string
    {
        throw new \BadMethodCallException('Phase 2');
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
        throw new \BadMethodCallException('Phase 2');
    }

    public function getStructure(): BibleStructure
    {
        throw new \BadMethodCallException('Phase 2');
    }

    private static function resolveModuleType(SwordModuleType|string|null $moduleType): SwordModuleType
    {
        if ($moduleType === null) {
            return SwordModuleType::ZTEXT;
        }

        if ($moduleType instanceof SwordModuleType) {
            return $moduleType;
        }

        $resolved = SwordModuleType::tryFrom($moduleType);
        if ($resolved === null) {
            throw new \ValueError(sprintf('ModDrv/module_type "%s" is not supported.', $moduleType));
        }

        return $resolved;
    }
}
