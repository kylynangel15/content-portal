<?php

namespace App\Features\Watermarks\Enums;

use App\Enums\MethodsTrait;

enum WatermarkTypeEnum: string
{
    use MethodsTrait;

    case Text = 'text';

    case Image = 'image';
}
