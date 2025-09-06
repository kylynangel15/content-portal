<?php

namespace App\Features\Collections\Services\Interfaces;

use App\Features\Collections\Models\Collection;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Models\Role;

interface CollectionOrganizationServiceInterface
{
    /**
     * Assign a collection to specific organizations.
     *
     * @param Collection $collection
     * @param array $payload
     * @return void
     */
    public function assignToOrganizations(Collection $collection, array $payload): void;

    /**
     * Remove a collection from a specific organization.
     *
     * @param Collection $collection
     * @param Organization $organization
     * @return void
     */
    public function removeFromOrganization(Collection $collection, Organization $organization): void;
}
