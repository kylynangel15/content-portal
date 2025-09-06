<?php

namespace App\Features\Roles\Controllers;

use App\Features\Roles\Models\Role;
use App\Features\Roles\Requests\RoleUsers\RoleUserAssignRequest;
use App\Features\Roles\Requests\RoleUsers\RoleUserIndexRequest;
use App\Features\Roles\Resources\RoleResource;
use App\Features\Roles\Services\Interfaces\RoleUserServiceInterface;
use App\Features\Users\Resources\UserResource;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RoleUserController extends BaseController
{
    public function __construct(
        private readonly RoleUserServiceInterface $roleUserService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleUserIndexRequest $request, Role $role)
    {
        $users = $this->roleUserService->index($role, $request->validated());

        return ResponseHelper::success(UserResource::collection($users));
    }

    public function sync(RoleUserAssignRequest $request, Role $role)
    {
        $role = $this->roleUserService->syncRoleForUsers($role, $request->validated());

        return ResponseHelper::success([], status: Response::HTTP_CREATED);
    }
}
