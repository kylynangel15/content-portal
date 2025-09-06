<?php

namespace App\Features\Roles\Services\Interfaces;

use App\Features\Roles\Models\Permission;
use App\Features\Roles\Models\Role;

interface PermissionServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload);

    public function update(array $payload, Permission $permission);

    public function syncPermissions(Role $role, array|Permission $permissions);
}