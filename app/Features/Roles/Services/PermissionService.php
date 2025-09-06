<?php

namespace App\Features\Roles\Services;

use App\Features\Roles\Models\Permission;
use App\Features\Roles\Models\Role;
use App\Features\Roles\Services\Interfaces\PermissionServiceInterface;
use App\Http\Helpers\SearchModelHelper;

class PermissionService implements PermissionServiceInterface
{
    public function index(array $parameters)
    {
        return SearchModelHelper::getResults(Permission::query(), $parameters);
    }

    public function store(array $payload)
    {
        $permission = Permission::create($payload);

        return $permission;
    }

    public function update(array $payload, Permission $permission)
    {
        $permission->update($payload);

        return $permission->refresh();
    }

    public function syncPermissions(Role $role, array|Permission $permissions): Role
    {
        if ($permissions instanceof Permission) {
            $permissions = [$permissions->name];
        }

        $role->syncPermissions($permissions);

        return $role;
    }
}