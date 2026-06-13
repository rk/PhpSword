<?php

declare(strict_types=1);

namespace rk\PhpSword;

use ZipArchive;

use function rk\PhpSword\pathLikeToStr;

/**
 * SWORD module discovery ported from PySword pysword/modules.py SwordModules.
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

    /** @var list<string> */
    private array $tempFolders = [];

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
            try {
                $this->swordPaths = array_map(
                    static fn (mixed $path): string => pathLikeToStr($path),
                    $pathList,
                );
            } catch (\TypeError) {
                throw new \TypeError('`path` should be a string, SplFileInfo, or Stringable object.');
            }
        }
    }

    public function __destruct()
    {
        foreach ($this->tempFolders as $tempFolder) {
            $this->removeDirectory($tempFolder);
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function parseModules(): array
    {
        foreach ($this->swordPaths as $path) {
            if (str_ends_with(strtolower($path), '.zip')) {
                $moduleFolder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'php-sword-' . uniqid('', true);
                mkdir($moduleFolder, 0777, true);
                $this->tempFolders[] = $moduleFolder;
                $zip = new ZipArchive();
                if ($zip->open($path) === true) {
                    $zip->extractTo($moduleFolder);
                    $zip->close();
                }
            } else {
                $moduleFolder = $path;
            }

            $confFolder = $moduleFolder . DIRECTORY_SEPARATOR . 'mods.d';
            if (!is_dir($confFolder)) {
                continue;
            }

            foreach (scandir($confFolder) ?: [] as $file) {
                if (str_ends_with($file, '.conf')) {
                    $this->parseConfFile($confFolder . DIRECTORY_SEPARATOR . $file, $moduleFolder);
                }
            }
        }

        return $this->modules;
    }

    public function getBibleFromModule(string $moduleKey, ?string $cipher = null): SwordBible
    {
        $bibleModule = $this->modules[$moduleKey];
        $modulePath = $this->modulePaths[$moduleKey] . DIRECTORY_SEPARATOR . $bibleModule['datapath'];
        $moduleType = strtolower((string) $bibleModule['moddrv']);
        $moduleVersification = strtolower((string) ($bibleModule['versification'] ?? 'kjv'));
        $moduleEncoding = isset($bibleModule['encoding']) ? strtolower((string) $bibleModule['encoding']) : null;
        $sourceType = isset($bibleModule['sourcetype']) ? (string) $bibleModule['sourcetype'] : null;
        $blockType = isset($bibleModule['blocktype']) ? (string) $bibleModule['blocktype'] : BlockType::BOOK->value;
        $compressType = isset($bibleModule['compress_type']) ? (string) $bibleModule['compress_type'] : CompressType::ZIP->value;
        $cipherKey = $cipher ?? ($bibleModule['cipherkey'] ?? null);

        return $this->createBible(
            $modulePath,
            $moduleType,
            $moduleVersification,
            $moduleEncoding,
            $sourceType,
            $blockType,
            $compressType,
            is_string($cipherKey) ? $cipherKey : null,
        );
    }

    protected function createBible(
        string $modulePath,
        string $moduleType,
        string $moduleVersification,
        ?string $moduleEncoding,
        ?string $sourceType,
        string $blockType,
        string $compressType,
        ?string $cipherKey,
    ): SwordBible {
        return SwordBible::create(
            $modulePath,
            $moduleType,
            $moduleVersification,
            $moduleEncoding,
            $sourceType,
            $blockType,
            $compressType,
            $cipherKey,
        );
    }

    private function parseConfFile(string $confFilename, string $moduleFolder): void
    {
        $confFileLines = [];
        try {
            if ($this->encoding === null) {
                $contents = file_get_contents($confFilename);
                if ($contents === false) {
                    return;
                }
                if (!mb_check_encoding($contents, 'UTF-8')) {
                    $this->encoding = 'ISO-8859-1';
                }
                $confFileLines = preg_split('/\r\n|\r|\n/', $contents) ?: [];
            } else {
                $contents = file_get_contents($confFilename);
                if ($contents === false) {
                    return;
                }
                $decoded = @iconv($this->encoding, 'UTF-8//IGNORE', $contents);
                $confFileLines = preg_split('/\r\n|\r|\n/', $decoded !== false ? $decoded : $contents) ?: [];
            }
        } catch (\Throwable) {
            return;
        }

        $moduleConf = [];
        $moduleName = '';
        $curKey = '';
        foreach ($confFileLines as $line) {
            if (str_starts_with($line, '#')) {
                continue;
            }
            $line = trim($line);
            if (str_starts_with($line, '[') && str_ends_with($line, ']')) {
                if ($moduleName !== '') {
                    $this->modules[$moduleName] = $moduleConf;
                    $this->modulePaths[$moduleName] = $moduleFolder;
                }
                $moduleName = substr($line, 1, -1);
                $moduleConf = [];
                continue;
            }

            $lineSplit = explode('=', $line, 2);
            if (count($lineSplit) > 1) {
                $curKey = strtolower($lineSplit[0]);
                $moduleConf[$curKey] = $lineSplit[1];
            } elseif ($curKey !== '' && $line !== '') {
                $moduleConf[$curKey] .= "\n" . $line;
            }
        }

        if ($moduleName !== '') {
            $this->modules[$moduleName] = $moduleConf;
            $this->modulePaths[$moduleName] = $moduleFolder;
        }
    }

    private function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = scandir($directory);
        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->removeDirectory($path);
            } else {
                @unlink($path);
            }
        }

        @rmdir($directory);
    }
}
