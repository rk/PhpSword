<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

if (getenv('PHP_SWORD_AUTO_DOWNLOAD') === '1') {
    rk\PhpSword\Tests\Support\DownloadBibles::run(quiet: true);
}
