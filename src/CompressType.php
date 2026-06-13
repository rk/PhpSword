<?php

declare(strict_types=1);

namespace rk\PhpSword;

enum CompressType: string
{
    case ZIP = 'ZIP';
    case BZIP2 = 'BZIP2';
    case XZ = 'XZ';
    case LZSS = 'LZSS';
}
