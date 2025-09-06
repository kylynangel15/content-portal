<?php

namespace App\Features\Roles\Controllers;

use App\Features\Roles\Models\Permission;
use App\Features\Roles\Requests\Permissions\PermissionIndexRequest;
use App\Features\Roles\Requests\Permissions\PermissionStoreRequest;
use App\Features\Roles\Requests\Permissions\PermissionUpdateRequest;
use App\Features\Roles\Resources\PermissionResource;
use App\Features\Roles\Services\Interfaces\PermissionServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class PermissionController extends BaseController
{
    public function __construct(
        private readonly PermissionServiceInterface $permissionService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(PermissionIndexRequest $request)
    {
        $permissions = $this->permissionService->index($request->validated());

        return ResponseHelper::success(PermissionResource::collection($permissions));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionStoreRequest $request)
    {
        $role = $this->permissionService->store($request->validated());

        return ResponseHelper::success(PermissionResource::make($role), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        Gate::authorize('view', $permission);

        return ResponseHelper::success(PermissionResource::make($permission));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PermissionUpdateRequest $request, Permission $permission)
    {
        $this->permissionService->update($request->validated(), $permission);

        return ResponseHelper::success(PermissionResource::make($permission->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        Gate::authorize('delete', $permission);

        $permission->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
