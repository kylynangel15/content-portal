<?php

namespace App\Features\Organizations\Services\Interfaces;

use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Models\Role;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrganizationRoleServiceInterface
{
    public function index(Organization $organization, array $parameters): LengthAwarePaginator;

    public function store(Organization $organization, array $payload): Organization;

    public function update(Organization $organization, Role $role, array $payload): Organization;
}