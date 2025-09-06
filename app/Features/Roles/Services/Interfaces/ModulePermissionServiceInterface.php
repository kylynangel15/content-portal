<?php

namespace App\Features\Roles\Services\Interfaces;

use App\Features\Users\Models\User;

interface ModulePermissionServiceInterface
{
    /**
     * Check if a user has permission to perform an action on a module
     * 
     * @param User $user
     * @param string $module
     * @param string $action
     * @return array
     */
    public function checkPermission(User $user, string $module, string $action): array;
    
    /**
     * Get all modules with their structure information
     * 
     * @return array
     */
    public function getAllModules(): array;

    /**
     * Get a user's permissions organized by module
     * 
     * @param User $user
     * @return array
     */
    public function getUserPermissionsByModule(User $user): array;

    /**
     * Get all permissions organized by module
     * 
     * @return array
     */
    public function getAllPermissionsByModule(): array;

    /**
     * Get all permissions for a module including its submodules
     * 
     * @param string $module
     * @return array
     */
    public function getAllPermissionsForModule(string $module): array;
}
