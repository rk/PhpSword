<?php

declare(strict_types=1);

namespace rk\PhpSword\Tests\Support;

trait Phase2Skipped
{
    protected function skipUntilPhase2(): void
    {
        $this->markTestSkipped('Awaiting Phase 2 implementation');
    }
}
