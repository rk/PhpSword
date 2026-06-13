<?php

declare(strict_types=1);

namespace rk\PhpSword;

enum SwordModuleType: string
{
    case RAWTEXT = 'rawtext';
    case RAWTEXT4 = 'rawtext4';
    case ZTEXT = 'ztext';
    case ZTEXT4 = 'ztext4';
}
