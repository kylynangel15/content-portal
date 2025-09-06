<?php

namespace App\Features\Auth\Controllers;

use App\Features\Auth\Requests\CheckPermissionRequest;
use App\Features\Auth\Requests\LoginRequest;
use App\Features\Auth\Requests\RegisterRequest;
use App\Features\Auth\Resources\UserLoginResource;
use App\Features\Roles\Services\Interfaces\ModulePermissionServiceInterface;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends BaseController
{
    public function __construct(
        private readonly ModulePermissionServiceInterface $modulePermissionService
    ) {
    }

    public function login(LoginRequest $request)
    {
        $validate = Auth::attempt($request->validated());

        if ($validate) {
            $user = Auth::user();

            $this->updateLastLoginTimestamp($user);

            $mins = (int) config('sanctum.expiration');
            $token = $user->createToken('auth', ['*'], now()->addMinutes($mins));

            $user->token = $token->plainTextToken;
            $user->token_expiration = $token->accessToken->expires_at;

            // Load relationships needed for the response
            $user->load(['organizations', 'roles', 'permissions']);

            // Get permissions grouped by module
            $permissionsByModule = $this->modulePermissionService->getUserPermissionsByModule($user);
            $user->permissions_by_module = $permissionsByModule;

            return ResponseHelper::success(UserLoginResource::make($user));
        } else {
            return ResponseHelper::error(__('auth.login.wrong_credential'), status: Response::HTTP_UNAUTHORIZED);
        }
    }

    private function updateLastLoginTimestamp(User $user): void
    {
        if (! $user->is_active) {
            $user->is_active = true;
        }

        $user->last_login_at = now();
        $user->save();
    }

    public function logout(Request $request)
    {
        $user = $request->user(); // Get the authenticated user

        if ($user) {
            $user->tokens()->delete(); // Revoke all tokens
        }

        return ResponseHelper::success(message: 'Logged out successfully');
    }

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'company' => $validated['company'],
            'department' => $validated['department_id'],
            'position' => $validated['position'],
            'status' => UserStatus::REQUESTED->value, // Set the status to "requested"
        ]);

        return ResponseHelper::success(message: 'User registered successfully', status: Response::HTTP_CREATED);
    }

    /**
     * Check if the authenticated user has permission to a specific module action
     * 
     * @param CheckPermissionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkPermission(CheckPermissionRequest $request)
    {
        $module = $request->validated('module');
        $action = $request->validated('action');

        $result = $this->modulePermissionService->checkPermission(Auth::user(), $module, $action);

        return ResponseHelper::success($result);
    }
}
