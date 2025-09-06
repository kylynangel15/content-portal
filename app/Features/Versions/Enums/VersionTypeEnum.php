<?php

namespace App\Features\Versions\Enums;

use App\Enums\MethodsTrait;

enum VersionTypeEnum: string
{
    use MethodsTrait;

    case PDF = 'PDF';

    case Docs = 'Docs';

    case XML = 'XML';
}
