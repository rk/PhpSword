<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Testament file handle manager ported from PySword pysword/bible.py Testament.
 *
 * File handles and size fields are set dynamically from the constructor `$files` map
 * (e.g. `v2b_name`, `v2b_size`, `test_file_1`).
 *
 * @property resource $v2b_name
 * @property resource $b2l_name
 * @property resource $text_name
 * @property resource $v2l_name
 * @property int $v2b_size
 * @property int $b2l_size
 * @property int $text_size
 * @property int $v2l_size
 */
#[\AllowDynamicProperties]
class Testament
{
    public readonly string $name;

    /** @var list<mixed> */
    private array $openFiles = [];

    /**
     * @param array<string, string> $files
     */
    public function __construct(string $testamentName, array $files = [])
    {
        $this->name = $testamentName;

        foreach ($files as $key => $path) {
            if (!is_file($path)) {
                throw new \RuntimeException(sprintf('Cannot open file: %s', $path));
            }

            $handle = fopen($path, 'rb');
            if ($handle === false) {
                throw new \RuntimeException(sprintf('Cannot open file: %s', $path));
            }

            $this->{$key} = $handle;
            $this->openFiles[] = $handle;

            $prefix = explode('_', $key)[0];
            $sizeKey = $prefix . '_size';
            $stat = fstat($handle);
            $this->{$sizeKey} = $stat['size'] ?? 0;
        }
    }

    public function __destruct()
    {
        foreach ($this->openFiles as $fileHandle) {
            if (is_resource($fileHandle)) {
                fclose($fileHandle);
            }
        }
    }
}
