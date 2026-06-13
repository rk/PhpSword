<?php

declare(strict_types=1);

namespace rk\PhpSword;

class RawTextModule4 extends RawTextModule
{
    protected function initializeModuleDefaults(): void
    {
        $this->verseRecordFormat = 'V1/V2';
        $this->verseRecordSize = 8;
    }
}
