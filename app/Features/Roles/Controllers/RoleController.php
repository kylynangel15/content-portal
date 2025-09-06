<?php

namespace App\Features\Roles\Controllers;

use App\Features\Roles\Models\Role;
use App\Features\Roles\Requests\Roles\RoleIndexRequest;
use App\Features\Roles\Requests\Roles\RoleStoreRequest;
use App\Features\Roles\Requests\Roles\RoleUpdateRequest;
use App\Features\Roles\Resources\RoleResource;
use App\Features\Roles\Services\Interfaces\RoleServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class RoleController extends BaseController
{
    public function __construct(
        private readonly RoleServiceInterface $roleService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $roles = $this->roleService->index($request->validated());

        return ResponseHelper::success(RoleResource::collection($roles));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleStoreRequest $request)
    {
        $role = $this->roleService->store($request->validated());

        return ResponseHelper::success(roleResource::make($role), status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        Gate::authorize('view', $role);

        $role->load(['permissions', 'users']);

        return ResponseHelper::success(RoleResource::make($role));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleUpdateRequest $request, Role $role)
    {
        $this->roleService->update($request->validated(), $role);

        return ResponseHelper::success(RoleResource::make($role->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        Gate::authorize('delete', $role);

        $role->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
