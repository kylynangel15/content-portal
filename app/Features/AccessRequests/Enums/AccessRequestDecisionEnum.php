<?php

namespace App\Features\AccessRequests\Enums;

use App\Enums\MethodsTrait;

enum AccessRequestDecisionEnum: string
{
    use MethodsTrait;

    case Approve = 'approve';

    case Reject = 'reject';
}
