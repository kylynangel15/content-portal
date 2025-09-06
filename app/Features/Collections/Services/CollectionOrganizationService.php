<?php

namespace App\Features\Collections\Services;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Services\Interfaces\CollectionOrganizationServiceInterface;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Models\Role;
use App\Helpers\SyncModelsHelper;

class CollectionOrganizationService implements CollectionOrganizationServiceInterface
{
    /**
     * Assign a collection to specific organizations.
     *
     * @param Collection $collection
     * @param array $payload
     * @return void
     */
    public function assignToOrganizations(Collection $collection, array $payload): void
    {
        // Sync the collection with the specified organizations
        SyncModelsHelper::toggle($collection, 'organizations', $payload['organization_ids']);
    }

    /**
     * Remove a collection from specific role under an organization.
     *
     * @param Collection $collection
     * @param Organization $organization
     * @return void
     */
    public function removeFromOrganization(Collection $collection, Organization $organization): void
    {
        // Remove the collection from the specified organization
        SyncModelsHelper::toggle($collection, 'organizations', [$organization->id], 'detach');
    }
}
