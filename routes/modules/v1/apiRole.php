<?php

use App\Features\Roles\Controllers\ModulePermissionController;
use App\Features\Roles\Controllers\PermissionController;
use App\Features\Roles\Controllers\RoleController;
use App\Features\Roles\Controllers\RoleUserController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);

        Route::get('roles/{role}/users', [RoleUserController::class, 'index']);
        Route::post('roles/{role}/users', [RoleUserController::class, 'sync']);

        // Module permissions endpoints
        Route::get('modules', [ModulePermissionController::class, 'getAllModules']);
        Route::get('modules/permissions', [ModulePermissionController::class, 'getAllPermissionsByModule']);
        Route::post('module-permissions/check', [ModulePermissionController::class, 'check']);
        Route::get('module-permissions', [ModulePermissionController::class, 'getUserPermissions']);
});
