<?php

namespace App\Features\Users\Controllers;

use App\Features\Users\Controllers\BaseController;
use App\Features\Users\Models\User;
use App\Features\Users\Requests\Users\AvailableUserIndexRequest;
use App\Features\Users\Requests\Users\IntelsatAdminIndexRequest;
use App\Features\Users\Requests\Users\OrganizationAdminIndexRequest;
use App\Features\Users\Requests\Users\OrganizationUserIndexRequest;
use App\Features\Users\Requests\Users\UserIndexRequest;
use App\Features\Users\Requests\Users\UserBulkImportRequest;
use App\Features\Users\Requests\Users\UserStoreRequest;
use App\Features\Users\Requests\Users\UserUpdateRequest;
use App\Features\Users\Resources\UserResource;
use App\Features\Users\Services\Interfaces\BulkImportServiceInterface;
use App\Features\Users\Services\Interfaces\UserServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class UserController extends BaseController
{
    public function __construct(
        private readonly UserServiceInterface $userService,
        private readonly BulkImportServiceInterface $bulkImportService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(UserIndexRequest $request)
    {
        $users = $this->userService->getUsers($request->validated());

        return ResponseHelper::success(UserResource::collection($users));
    }

    /**
     * Display a listing of the resource.
     */
    public function getAvailableUsers(AvailableUserIndexRequest $request)
    {
        $availableUsers = $this->userService->getAvailableUsers($request->validated());

        return ResponseHelper::success(UserResource::collection($availableUsers));
    }

    /**
     * Display a listing of the resource.
     */
    public function getOrganizationUsers(OrganizationUserIndexRequest $request)
    {
        $organizationUsers = $this->userService->getOrganizationUsers($request->validated());

        return ResponseHelper::success(UserResource::collection($organizationUsers));
    }

    /**
     * Display a listing of the resource.
     */
    public function getOrganizationAdmins(OrganizationAdminIndexRequest $request)
    {
        $organizationAdmins = $this->userService->getOrganizationAdmins($request->validated());

        return ResponseHelper::success(UserResource::collection($organizationAdmins));
    }

    /**
     * Display a listing of the resource.
     */
    public function getIntelsatAdmins(IntelsatAdminIndexRequest $request)
    {
        $intelsatAdmins = $this->userService->getIntelsatAdmins($request->validated());

        return ResponseHelper::success(UserResource::collection($intelsatAdmins));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {
        $user = $this->userService->store($request->validated());
        $user->load('roles');

        return ResponseHelper::success(UserResource::make($user), status: Response::HTTP_CREATED);
    }

    /**
     * Store multiple users.
     */
    public function bulkImport(UserBulkImportRequest $request)
    {
        $this->bulkImportService->import($request->validated());

        return ResponseHelper::success([], status: Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        Gate::authorize('view', $user);

        $user->load(['roles', 'organizations']);

        return ResponseHelper::success(UserResource::make($user));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, string $id)
    {
        $user = User::findOrfail($id);
        $this->userService->update($request->validated(), $user);

        return ResponseHelper::success(UserResource::make($user->refresh()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return ResponseHelper::success([], status: Response::HTTP_NO_CONTENT);
    }
}
