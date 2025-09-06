<?php

namespace App\Features\Roles\Observers;

use App\Constants\DefaultRolePermissionGuard;
use App\Features\Roles\Models\Role;

class RoleObserver
{
    public function creating(Role $role)
    {
        // $role->guard_name = $role->guard_name ?? DefaultRolePermissionGuard::name;
        $role->guard_name = DefaultRolePermissionGuard::name;

        if (! $role->public_name) {
            $role->public_name = ucwords(str_replace('-', ' ', $role->name));
        }
    }
}