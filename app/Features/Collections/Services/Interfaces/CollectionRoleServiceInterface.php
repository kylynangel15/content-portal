<?php

namespace App\Features\Collections\Services\Interfaces;

use App\Features\Collections\Models\Collection;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Models\Role;

interface CollectionRoleServiceInterface
{
    /**
     * Assign a collection to specific roles under an organization.
     *
     * @param Collection $collection
     * @param Organization $organization
     * @param array $payload
     * @return void
     */
    public function assignToOrganizationRoles(Collection $collection, Organization $organization, array $payload): void;

    /**
     * Remove a collection from specific roles under an organization.
     *
     * @param Collection $collection
     * @param Organization $organization
     * @param Role $role
     * @return void
     */
    public function removeFromOrganizationRole(Collection $collection, Organization $organization, Role $role): void;
}
