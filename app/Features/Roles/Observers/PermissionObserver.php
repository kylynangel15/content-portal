<?php

namespace App\Features\Roles\Observers;

use App\Constants\DefaultRolePermissionGuard;
use App\Features\Roles\Models\Permission;

class PermissionObserver
{
    public function creating(Permission $permission)
    {
        // $permission->guard_name = $permission->guard_name ?? DefaultRolePermissionGuard::name;
        $permission->guard_name = DefaultRolePermissionGuard::name;
    }
}
