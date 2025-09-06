<?php

namespace App\Features\Roles\Controllers;

use App\Features\Roles\Requests\ModulePermission\CheckPermissionRequest;
use App\Features\Roles\Services\Interfaces\ModulePermissionServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModulePermissionController extends BaseController
{
    /**
     * @var ModulePermissionServiceInterface
     */
    private $modulePermissionService;

    /**
     * ModulePermissionController constructor.
     * 
     * @param ModulePermissionServiceInterface $modulePermissionService
     */
    public function __construct(ModulePermissionServiceInterface $modulePermissionService)
    {
        $this->modulePermissionService = $modulePermissionService;
    }

    /**
     * Get all available modules
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllModules()
    {
        return ResponseHelper::success([
            'modules' => $this->modulePermissionService->getAllModules(),
        ]);
    }

    /**
     * Check if the authenticated user has permission to a specific module
     * 
     * @param CheckPermissionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function check(CheckPermissionRequest $request)
    {
        $module = $request->validated('module');
        $action = $request->validated('action');
        $user = Auth::user();

        $result = $this->modulePermissionService->checkPermission($user, $module, $action);

        return ResponseHelper::success($result);
    }

    /**
     * Get all permissions for the authenticated user by module
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUserPermissions(Request $request)
    {
        $user = Auth::user();
        $permissionsByModule = $this->modulePermissionService->getUserPermissionsByModule($user);

        return ResponseHelper::success([
            'permissions' => $permissionsByModule,
        ]);
    }

    /**
     * Get all available permissions by module
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllPermissionsByModule()
    {
        $permissionsByModule = $this->modulePermissionService->getAllPermissionsByModule();

        return ResponseHelper::success([
            'permissions' => $permissionsByModule,
        ]);
    }
}
