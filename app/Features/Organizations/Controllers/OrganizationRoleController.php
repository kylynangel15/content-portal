<?php

namespace App\Features\Organizations\Controllers;

use App\Features\Organizations\Services\Interfaces\OrganizationRoleServiceInterface;
use App\Features\Organizations\Controllers\BaseController;
use App\Features\Organizations\Models\Organization;
use App\Features\Organizations\Requests\OrganizationRoles\OrganizationRoleIndexRequest;
use App\Features\Organizations\Requests\OrganizationRoles\OrganizationRoleStoreRequest;
use App\Features\Organizations\Requests\OrganizationRoles\OrganizationRoleUpdateRequest;
use App\Features\Organizations\Resources\OrganizationRoleResource;
use App\Features\Roles\Models\Role;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OrganizationRoleController extends BaseController
{
    public function __construct(
        private readonly OrganizationRoleServiceInterface $organizationRoleService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(OrganizationRoleIndexRequest $request, Organization $organization)
    {
        $roles = $this->organizationRoleService->index($organization, $request->validated());

        return ResponseHelper::success(OrganizationRoleResource::collection($roles));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrganizationRoleStoreRequest $request, Organization $organization)
    {
        Gate::authorize('create', [Role::class, $organization->id]);

        $role = $this->organizationRoleService->store($organization, $request->validated());

        return ResponseHelper::success(OrganizationRoleResource::make($role), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Organization $organization, Role $role)
    {
        Gate::authorize('view', $role);

        $role->load('permissions');

        return ResponseHelper::success(OrganizationRoleResource::make($role));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrganizationRoleUpdateRequest $request, Organization $organization, Role $role)
    {
        Gate::authorize('update', [$role, $organization->id]);

        $this->organizationRoleService->update($organization, $role, $request->validated());

        return ResponseHelper::success(OrganizationRoleResource::make($role->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Organization $organization, Role $role)
    {
        Gate::authorize('delete', [$role, $organization->id]);

        $role->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
