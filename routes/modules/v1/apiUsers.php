<?php

use App\Features\Users\Controllers\UserController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::apiResource('users', UserController::class);
        Route::get('available-users', [UserController::class, 'getAvailableUsers'])->name('available-users.index');
        Route::get('organization-users', [UserController::class, 'getOrganizationUsers'])->name('organization-users.index');
        Route::get('organization-admins', [UserController::class, 'getOrganizationAdmins'])->name('organization-admins.index');
        Route::get('intelsat-admins', [UserController::class, 'getIntelsatAdmins'])->name('intelsat-admins.index');

        Route::post('users/bulk-import', [UserController::class, 'bulkImport']);
});