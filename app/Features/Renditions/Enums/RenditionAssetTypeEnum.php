<?php

namespace App\Features\Renditions\Enums;

use App\Enums\MethodsTrait;

enum RenditionAssetTypeEnum: string
{
    use MethodsTrait;

    case Image = 'image';

    case Video = 'video';

    case Audio = 'audio';
}
