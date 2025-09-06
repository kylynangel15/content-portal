<?php

namespace App\Features\Users\Enums;

use App\Enums\MethodsTrait;

enum UserStatus: string
{
    use MethodsTrait;

    case REQUESTED = 'requested';

    case APPROVED = 'approved';

    case REJECTED = 'rejected';

    case ACCEPTED = 'accepted';

    case INVITED = 'invited';

    case INVITE_NOT_SENT = 'invite-not-sent';

    case EXPIRED = 'expired';

    case SSO_LOGIN = 'sso-login';
}
