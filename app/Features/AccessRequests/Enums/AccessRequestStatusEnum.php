<?php

namespace App\Features\AccessRequests\Enums;

use App\Enums\MethodsTrait;

enum AccessRequestStatusEnum: string
{
    use MethodsTrait;

    case Pending = 'pending';

    case Approved = 'approved';

    case Rejected = 'rejected';
}
