<?php

namespace App\Features\Publications\Enums;

use App\Enums\MethodsTrait;

enum PublicationStatusEnum: string
{
    use MethodsTrait;

    case Draft = 'draft';

    case Published = 'published';

    case Processing = 'processing';

    case Failed = 'failed';
}
