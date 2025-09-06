<?php

namespace App\Features\Packages\Enums;

use App\Enums\MethodsTrait;

enum PackageStatusEnum: string
{
    use MethodsTrait;

    case Queued = 'queued';

    case Processing = 'processing';

    case Finished = 'finished';

    case Failed = 'failed';

}
