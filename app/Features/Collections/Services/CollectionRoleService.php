<?php

namespace App\Features\Collections\Services;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\Interfaces\CollectionRoleServiceInterface;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Models\Role;
use App\Helpers\SyncModelsHelper;

class CollectionRoleService implements CollectionRoleServiceInterface
{
    /**
     * Assign a collection to specific roles under an organization.
     *
     * @param Collection $collection
     * @param Organization $organization
     * @param array $payload
     * @return void
     */
    public function assignToOrganizationRoles(Collection $collection, Organization $organization, array $payload): void
    {
        // Get the roles that belong to the organization
        $organizationRoleIds = $organization->roles()
            ->whereIn('roles.id', $payload['role_ids'])
            ->pluck('roles.id')
            ->toArray();

        // Sync the collection with the specified roles
        SyncModelsHelper::toggle($collection, 'roles', $organizationRoleIds, $payload['action'] ?? 'sync');
    }

    /**
     * Remove a collection from specific role under an organization.
     *
     * @param Collection $collection
     * @param Organization $organization
     * @param Role $role
     * @return void
     */
    public function removeFromOrganizationRole(Collection $collection, Organization $organization, Role $role): void
    {
        // Remove the collection from the specified organization roles
        SyncModelsHelper::toggle($collection, 'roles', [$role->id], 'detach');
    }
}
