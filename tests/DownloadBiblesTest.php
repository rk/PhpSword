<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests;

use PHPUnit\Framework\TestCase;
use rk\PhpSword\Tests\Support\DownloadBibles;

final class DownloadBiblesTest extends TestCase
{
    public function testExpectedZipFilenamesIncludeKjvAndAsv(): void
    {
        $filenames = DownloadBibles::expectedZipFilenames();

        $this->assertContains('KJV.zip', $filenames);
        $this->assertContains('ASV.zip', $filenames);
        $this->assertCount(7, $filenames);
    }

    public function testTargetFolderExists(): void
    {
        $this->assertDirectoryExists(DownloadBibles::targetFolder());
    }
}
