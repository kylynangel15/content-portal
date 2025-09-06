<?php

namespace App\Features\Roles\Services\Interfaces;

use App\Features\Roles\Models\Role;

interface RoleServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload);

    public function update(array $payload, Role $role);
}