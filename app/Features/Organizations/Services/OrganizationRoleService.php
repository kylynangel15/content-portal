<?php

namespace App\Features\Organizations\Services;

use App\Features\Organizations\Models\Organization;
use App\Features\Organizations\Services\Interfaces\OrganizationRoleServiceInterface;
use App\Features\Roles\Models\Role;
use App\Features\Roles\Services\Interfaces\RoleServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class OrganizationRoleService implements OrganizationRoleServiceInterface
{
    public function __construct(
        private RoleServiceInterface $roleService
    ) {
    }

    public function index(Organization $organization, array $parameters): LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);

        return $organization->roles()
            ->paginate($perPage, ['*'], 'page', $currentPage);
    }

    public function store(Organization $organization, array $payload): Organization
    {
        $payload['organization_id'] = $organization->id;

        $role = $this->roleService->store($payload);

        return $role;
    }

    public function update(Organization $organization, Role $role, array $payload): Organization
    {
        $role = $this->roleService->update($payload, $role);

        return $role->refresh();
    }
}