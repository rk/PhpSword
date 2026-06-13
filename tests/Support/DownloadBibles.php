<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests\Support;

/**
 * Download and extract SWORD Bible modules for integration tests.
 *
 * Ported from PySword tests/resources/download_bibles.py with KJV added.
 */
final class DownloadBibles
{
    /** @var list<array{0: string, 1: string}> */
    private const BIBLES = [
        // ChiPinyin: FTP mirror unreachable; no HTTP substitute found (see README / CHANGELOG).
        ['ftp://ftp.xiphos.org/zip/chipinyin.zip', 'chipinyin.zip'],
        ['ftp://ftp.xiphos.org/zip/bsv.zip', 'bsv.zip'],
        ['http://www.crosswire.org/ftpmirror/pub/sword/packages/rawzip/FinPR.zip', 'FinPR.zip'],
        ['http://www.crosswire.org/ftpmirror/pub/sword/packages/rawzip/ASV.zip', 'ASV.zip'],
        ['http://www.crosswire.org/ftpmirror/pub/sword/packages/rawzip/OSHB.zip', 'OSHB.zip'],
        ['http://www.crosswire.org/ftpmirror/pub/sword/packages/rawzip/SpaRV1909.zip', 'SpaRV1909.zip'],
        ['http://www.crosswire.org/ftpmirror/pub/sword/packages/rawzip/KJV.zip', 'KJV.zip'],
    ];

    public static function targetFolder(): string
    {
        return dirname(__DIR__) . '/resources';
    }

    public static function run(bool $quiet = false): void
    {
        $failures = [];
        foreach (self::BIBLES as [$url, $filename]) {
            try {
                self::getAndExtract($url, $filename, $quiet);
            } catch (\RuntimeException $e) {
                $failures[] = sprintf('%s: %s', $filename, $e->getMessage());
                if (!$quiet) {
                    fwrite(STDERR, sprintf("Warning: %s\n", $failures[count($failures) - 1]));
                }
            }
        }

        if ($failures !== []) {
            fwrite(STDERR, sprintf(
                "Download completed with %d failure(s). HTTP CrossWire modules may still be available.\n",
                count($failures),
            ));
        }
    }

    /**
     * @return list<string>
     */
    public static function expectedZipFilenames(): array
    {
        return array_map(static fn (array $bible): string => $bible[1], self::BIBLES);
    }

    private static function getAndExtract(string $url, string $filename, bool $quiet): void
    {
        $targetFolder = self::targetFolder();
        if (!is_dir($targetFolder) && !mkdir($targetFolder, 0777, true) && !is_dir($targetFolder)) {
            throw new \RuntimeException(sprintf('Failed to create directory %s', $targetFolder));
        }

        $targetFile = $targetFolder . DIRECTORY_SEPARATOR . $filename;

        if (self::isAlreadyPresent($targetFolder, $filename)) {
            if (!$quiet) {
                echo sprintf("Skipping %s (already present).\n", $filename);
            }

            return;
        }

        if (!$quiet) {
            echo sprintf("Downloading from %s...\n", $url);
        }

        $contents = self::download($url);
        if ($contents === '') {
            throw new \RuntimeException(sprintf('Failed to download %s from %s', $filename, $url));
        }

        if (file_put_contents($targetFile, $contents) === false) {
            throw new \RuntimeException(sprintf('Failed to write %s', $targetFile));
        }

        if (!$quiet) {
            echo sprintf("Extracting %s...\n", $filename);
        }

        $zip = new \ZipArchive();
        if ($zip->open($targetFile) !== true) {
            throw new \RuntimeException(sprintf('Failed to open zip archive %s', $targetFile));
        }

        if (!$zip->extractTo($targetFolder)) {
            $zip->close();
            throw new \RuntimeException(sprintf('Failed to extract %s', $targetFile));
        }

        $zip->close();
    }

    private static function isAlreadyPresent(string $targetFolder, string $filename): bool
    {
        $targetFile = $targetFolder . DIRECTORY_SEPARATOR . $filename;
        if (is_file($targetFile) && filesize($targetFile) > 0) {
            return true;
        }

        $moduleName = pathinfo($filename, PATHINFO_FILENAME);
        $modulesPath = $targetFolder . DIRECTORY_SEPARATOR . 'modules';
        if (!is_dir($modulesPath)) {
            return false;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($modulesPath, \FilesystemIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getFilename() === $moduleName . '.conf') {
                return true;
            }
        }

        return false;
    }

    private static function download(string $url): string
    {
        if (function_exists('curl_init')) {
            $handle = curl_init($url);
            curl_setopt_array($handle, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => 120,
            ]);
            $contents = curl_exec($handle);
            $error = curl_error($handle);
            curl_close($handle);

            if (is_string($contents) && $contents !== '') {
                return $contents;
            }

            throw new \RuntimeException(sprintf('cURL failed for %s: %s', $url, $error));
        }

        $context = stream_context_create([
            'http' => ['timeout' => 120],
            'ftp' => ['timeout' => 120],
        ]);

        $contents = @file_get_contents($url, false, $context);
        if ($contents === false) {
            throw new \RuntimeException(sprintf('Failed to download %s', $url));
        }

        return $contents;
    }
}
