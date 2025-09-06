<?php

namespace App\Features\Collections\Enums;

use App\Enums\MethodsTrait;

enum CollectionStatusEnum: string
{
    use MethodsTrait;

    case PUBLISHED = 'published';
    case DRAFT = 'draft';
}
