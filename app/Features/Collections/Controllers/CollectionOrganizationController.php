<?php

namespace App\Features\Collections\Controllers;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Requests\CollectionOrganizations\CollectionOrganizationAssignRequest;
use App\Features\Organizations\Models\Organization;
use App\Features\Collections\Services\Interfaces\CollectionOrganizationServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CollectionOrganizationController extends BaseController
{
    public function __construct(
        private readonly CollectionOrganizationServiceInterface $collectionOrganizationService
    ) {
    }

    /**
     * Assign a collection to an organization
     * Only Intelsat Admins can perform this action
     */
    public function assignToOrganization(CollectionOrganizationAssignRequest $request, Collection $collection)
    {
        $this->collectionOrganizationService->assignToOrganizations($collection, $request->validated());

        return ResponseHelper::success(
            [], 
            __('collections.assigned-to-organizations'), 
            Response::HTTP_OK
        );
    }

    /**
     * Remove a collection from an organization
     * Only Intelsat Admins can perform this action
     */
    public function removeFromOrganization(Collection $collection, Organization $organization)
    {
        Gate::authorize('removeFromOrganization', $collection);

        $this->collectionOrganizationService->removeFromOrganization($collection, $organization);

        return ResponseHelper::success(
            [], 
            __('collections.removed-from-organization'), 
            Response::HTTP_OK
        );
    }
}
