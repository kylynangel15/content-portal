<?php

namespace App\Features\Roles\Services\Interfaces;

use App\Features\Roles\Models\Role;

interface RoleUserServiceInterface
{
    public function index(Role $role, array $parameters);

    public function syncRoleForUsers(Role $role, array $payload);
}