<?php

namespace App\Features\Collections\Controllers;

use App\Features\Collections\Models\Collection;
use App\Features\Collections\Requests\CollectionRoles\CollectionRoleAssignRequest;
use App\Features\Collections\Services\Interfaces\CollectionRoleServiceInterface;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CollectionRoleController extends Controller
{
    public function __construct(
        private readonly CollectionRoleServiceInterface $collectionRoleService
    ) {
    }

    /**
     * Assign a collection to specific roles under an organization.
     */
    public function assignToOrganizationRoles(
        CollectionRoleAssignRequest $request,
        Collection $collection,
        Organization $organization
    ) {
        $this->collectionRoleService->assignToOrganizationRoles(
            $collection,
            $organization,
            $request->validated()
        );

        return ResponseHelper::success(
            ['message' => __('collections.assigned-to-organization-roles')],
            status: Response::HTTP_OK
        );
    }

    /**
     * Remove a collection from specific roles under an organization.
     */
    public function removeFromOrganizationRole(
        Collection $collection,
        Organization $organization,
        Role $role
    ) {
        Gate::authorize('removeFromOrganizationRoles', $collection);

        $this->collectionRoleService->removeFromOrganizationRole(
            $collection,
            $organization,
            $role
        );

        return ResponseHelper::success(
            ['message' => __('collections.removed-from-organization-role')],
            status: Response::HTTP_OK
        );
    }
}
