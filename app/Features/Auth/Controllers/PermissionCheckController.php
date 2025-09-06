<?php

namespace App\Features\Auth\Controllers;

use App\Features\Roles\Enums\ModulesEnum;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Features\Auth\Requests\CheckModulePermissionRequest;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Support\Facades\Auth;

class PermissionCheckController extends Controller
{
    /**
     * Check if the user has permission to access a module
     *
     * @param CheckModulePermissionRequest $request
     * @return JsonResponse
     */
    public function check(CheckModulePermissionRequest $request): JsonResponse
    {
        $module = $request->validated('module');
        $user = Auth::user();

        // Check if the module exists
        if (!in_array($module, ModulesEnum::all())) {
            return ResponseHelper::error('Module not found', status: 404);
        }

        // Get all permissions for the module
        $permissions = PermissionsEnum::getAllForModuleWithSubmodules($module);

        // Check if the user has any of the permissions
        $hasPermission = false;
        foreach ($permissions as $permission) {
            if ($user->can($permission)) {
                $hasPermission = true;
                break;
            }
        }

        return ResponseHelper::success([
            'module' => $module,
            'has_permission' => $hasPermission,
        ]);
    }
}
