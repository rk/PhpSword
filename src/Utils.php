<?php

declare(strict_types=1);

namespace rk\PhpSword;

use SplFileInfo;
use Stringable;

/**
 * Convert a path-like value to a string representation.
 *
 * Ported from PySword pysword/utils.py path_like_to_str.
 */
function pathLikeToStr(mixed $path): string
{
    if (is_string($path)) {
        return $path;
    }

    if ($path instanceof SplFileInfo) {
        return $path->getPathname();
    }

    if (is_object($path) && method_exists($path, '__toString')) {
        return (string) $path;
    }

    throw new \TypeError('`path` should be a string, SplFileInfo, or Stringable object.');
}

/**
 * Returns the default SWORD datapath for the current platform.
 *
 * Ported from PySword pysword/modules.py get_platform_path.
 */
function getPlatformPath(): string
{
    if (PHP_OS_FAMILY === 'Windows') {
        $appData = getenv('APPDATA') ?: '';

        return $appData . DIRECTORY_SEPARATOR . 'Sword';
    }

    if (PHP_OS_FAMILY === 'Darwin') {
        $home = getenv('HOME') ?: '';

        return $home . '/Library/Application Support/Sword';
    }

    $home = getenv('HOME') ?: '';

    return $home . '/.sword';
}
