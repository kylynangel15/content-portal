<?php

namespace App\Features\Organizations\Controllers;

use App\Features\Organizations\Requests\OrganizationIndexRequest;
use App\Features\Organizations\Requests\OrganizationStoreRequest;
use App\Features\Organizations\Requests\OrganizationUpdateRequest;
use App\Features\Organizations\Resources\OrganizationResource;
use App\Features\Organizations\Services\Interfaces\OrganizationServiceInterface;
use App\Features\Organizations\Controllers\BaseController;
use App\Features\Organizations\Models\Organization;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class OrganizationController extends BaseController
{
    public function __construct(
        private readonly OrganizationServiceInterface $organizationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(OrganizationIndexRequest $request)
    {
        $organizations = $this->organizationService->index($request->validated());

        return ResponseHelper::success(OrganizationResource::collection($organizations));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrganizationStoreRequest $request)
    {
        Gate::authorize('create', Organization::class);

        $organization = $this->organizationService->store($request->validated());

        return ResponseHelper::success(OrganizationResource::make($organization), __('organizations.created'), Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Organization $organization)
    {
        Gate::authorize('view', $organization);

        $organization->load([
            'admins:id,first_name,last_name,email,department_id', 
            'users:id,first_name,last_name,email,department_id'
        ]);

        return ResponseHelper::success(OrganizationResource::make($organization));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OrganizationUpdateRequest $request, Organization $organization)
    {
        $this->organizationService->update($request->validated(), $organization);

        return ResponseHelper::success(OrganizationResource::make($organization));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Organization $organization)
    {
        Gate::authorize('delete', $organization);

        $organization->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
