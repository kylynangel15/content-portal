<?php

namespace App\Features\Roles\Enums;

enum RolesEnum: string
{
    case IntelsatAdmin = 'intelsat-admin';

    case OrganizationAdmin = 'organization-admin';

    case User = 'user';

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}