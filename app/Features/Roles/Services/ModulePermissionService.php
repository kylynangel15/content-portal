<?php

namespace App\Features\Roles\Services;

use App\Features\Roles\Enums\ModulesEnum;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Roles\Services\Interfaces\ModulePermissionServiceInterface;
use App\Features\Users\Models\User;

class ModulePermissionService implements ModulePermissionServiceInterface
{
    /**
     * Check if a user has permission to perform an action on a module
     * 
     * @param User $user
     * @param string $module
     * @param string $action
     * @return array
     */
    public function checkPermission(User $user, string $module, string $action): array
    {
        // Construct the permission name
        $permissionName = $this->constructPermissionName($module, $action);

        // Check if the user has the permission
        $hasPermission = $user->hasPermissionTo($permissionName);

        return [
            'has_permission' => $hasPermission,
            'module' => $module,
            'action' => $action,
            'permission' => $permissionName,
        ];
    }
    
    /**
     * Get all modules with their structure information
     * 
     * @return array
     */
    public function getAllModules(): array
    {
        $modules = ModulesEnum::getAllWithDisplayNames();
        
        // Add structure information to modules
        foreach ($modules as &$module) {
            $isMainModule = in_array($module['name'], ModulesEnum::getMainModules());
            $module['is_main_module'] = $isMainModule;

            if ($isMainModule) {
                $submodules = [];
                foreach (ModulesEnum::getSubmodules($module['name']) as $submoduleName) {
                    foreach ($modules as $m) {
                        if ($m['name'] === $submoduleName) {
                            $submodules[] = $m;
                            break;
                        }
                    }
                }
                $module['submodules'] = $submodules;
            } else if (ModulesEnum::isSubmodule($module['name'])) {
                $module['main_module'] = ModulesEnum::getMainModuleForSubmodule($module['name']);
            }
        }

        // Filter to only include main modules in the top level
        return array_filter($modules, function($module) {
            return $module['is_main_module'];
        });
    }

    /**
     * Get a user's permissions organized by module
     * 
     * @param User $user
     * @return array
     */
    public function getUserPermissionsByModule(User $user): array
    {
        $permissionsByModule = [];

        // Process main modules first
        foreach (ModulesEnum::getMainModules() as $mainModule) {
            $modulePermissions = PermissionsEnum::getByModule($mainModule);
            $userPermissions = [];

            foreach ($modulePermissions as $permission) {
                if ($user->hasPermissionTo($permission)) {
                    $userPermissions[] = $permission;
                }
            }

            $hasSubmodulePermissions = false;
            $submodules = [];

            // Process submodules
            foreach (ModulesEnum::getSubmodules($mainModule) as $submodule) {
                $submodulePermissions = PermissionsEnum::getByModule($submodule);
                $userSubmodulePermissions = [];

                foreach ($submodulePermissions as $permission) {
                    if ($user->hasPermissionTo($permission)) {
                        $userSubmodulePermissions[] = $permission;
                    }
                }

                if (!empty($userSubmodulePermissions)) {
                    $hasSubmodulePermissions = true;
                }

                $submodules[$submodule] = $userSubmodulePermissions;
            }

            // Only include the module if the user has permissions for it or its submodules
            if (!empty($userPermissions) || $hasSubmodulePermissions) {
                $permissionsByModule[$mainModule] = [
                    'permissions' => $userPermissions,
                    'submodules' => $submodules,
                ];
            }
        }

        return $permissionsByModule;
    }

    /**
     * Get all permissions organized by module
     * 
     * @return array
     */
    public function getAllPermissionsByModule(): array
    {
        $permissionsByModule = [];

        // Process main modules first
        foreach (ModulesEnum::getMainModules() as $mainModule) {
            $modulePermissions = PermissionsEnum::getByModule($mainModule);

            $permissionsByModule[$mainModule] = [
                'permissions' => $modulePermissions,
                'submodules' => [],
            ];

            // Process submodules
            foreach (ModulesEnum::getSubmodules($mainModule) as $submodule) {
                $submodulePermissions = PermissionsEnum::getByModule($submodule);
                $permissionsByModule[$mainModule]['submodules'][$submodule] = $submodulePermissions;
            }
        }

        return $permissionsByModule;
    }

    /**
     * Get all permissions for a module including its submodules
     * 
     * @param string $module
     * @return array
     */
    public function getAllPermissionsForModule(string $module): array
    {
        $permissions = PermissionsEnum::getByModule($module);

        // If it's a main module, include submodule permissions
        if (in_array($module, ModulesEnum::getMainModules())) {
            foreach (ModulesEnum::getSubmodules($module) as $submodule) {
                $permissions = array_merge($permissions, PermissionsEnum::getByModule($submodule));
            }
        }

        return $permissions;
    }

    /**
     * Construct a permission name from a module and action
     * 
     * @param string $module
     * @param string $action
     * @return string
     */
    private function constructPermissionName(string $module, string $action): string
    {
        // Simply concatenate the module and action with a dot
        return $module . '.' . $action;
    }
}
