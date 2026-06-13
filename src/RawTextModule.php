<?php

declare(strict_types=1);

namespace rk\PhpSword;

class RawTextModule extends SwordBible
{
    public function __construct(string $modulePath)
    {
        parent::__construct($modulePath);
    }
}
