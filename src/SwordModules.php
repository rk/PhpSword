<?php

declare(strict_types=1);

namespace rk\PhpSword;

use function rk\PhpSword\pathLikeToStr;

/**
 * SWORD module discovery stub.
 *
 * Ported from PySword pysword/modules.py SwordModules.
 */
class SwordModules
{
    /** @var list<string> */
    public array $swordPaths = [];

    /** @var array<string, array<string, mixed>> */
    public array $modules = [];

    /** @var array<string, string> */
    public array $modulePaths = [];

    private ?string $encoding = null;

    /**
     * @param string|list<string>|null $paths
     */
    public function __construct(string|array|null $paths = null, ?string $encoding = null)
    {
        $this->encoding = $encoding;

        if ($paths === null) {
            $this->swordPaths = [getPlatformPath()];
        } else {
            $pathList = is_array($paths) ? $paths : [$paths];
            $this->swordPaths = array_map(
                static fn (mixed $path): string => pathLikeToStr($path),
                $pathList,
            );
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function parseModules(): array
    {
        throw new \BadMethodCallException('Phase 2');
    }

    public function getBibleFromModule(string $moduleKey): SwordBible
    {
        throw new \BadMethodCallException(sprintf('Phase 2: encoding=%s', $this->encoding ?? 'null'));
    }

    public function getEncoding(): ?string
    {
        return $this->encoding;
    }
}
