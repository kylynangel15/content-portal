<?php

namespace App\Features\Renditions\Enums;

use App\Enums\MethodsTrait;

enum RenditionTypeEnum: string
{
    use MethodsTrait;

    case PDF = 'pdf';

    case Docs = 'docs';

    case XML = 'xml';
}
