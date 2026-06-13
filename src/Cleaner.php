<?php

declare(strict_types=1);

namespace rk\PhpSword;

abstract class Cleaner
{
    abstract public function clean(string $text): string;
}
