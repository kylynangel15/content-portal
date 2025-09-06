<?php

use App\Features\Organizations\Controllers\OrganizationController;
use App\Features\Organizations\Controllers\OrganizationRoleController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::apiResource('organizations', OrganizationController::class);

        Route::prefix('organizations/{organization}')
            ->as('organizations.')
            ->group(function () {
                Route::apiResource('roles', OrganizationRoleController::class);
            });
});
