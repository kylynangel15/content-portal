<?php

use App\Features\Collections\Controllers\CollectionController;
use App\Features\Collections\Controllers\CollectionCoverController;
use App\Features\Collections\Controllers\CollectionPublicationController;
use App\Features\Collections\Controllers\CollectionRoleController;
use App\Features\Collections\Controllers\CollectionOrganizationController;
use App\Features\Packages\Controllers\ParsePackageController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::apiResource('collections', CollectionController::class);

        Route::get('collections/{collection}/publications', [CollectionPublicationController::class, 'index']);
        Route::post('collections/{collection}/publications/', [CollectionPublicationController::class, 'sync']);
        Route::post('collections/{collection}/publications/{publication}/{action}', [CollectionPublicationController::class, 'toggle']);

        Route::get('collections/{collection}/covers/', [CollectionCoverController::class, 'index']);
        Route::post('collections/{collection}/covers/', [CollectionCoverController::class, 'sync']);
        Route::post('collections/{collection}/covers/{publication}/{action}', [CollectionCoverController::class, 'toggle']);

        // Assign collections to organizations (Intelsat Admin only)
        Route::post('collections/{collection}/organizations', [CollectionOrganizationController::class, 'assignToOrganization']);
        Route::delete('collections/{collection}/organizations/{organization}', [CollectionOrganizationController::class, 'removeFromOrganization']);

        // Assign/Remove collection to/from organization roles
        Route::post('collections/{collection}/organizations/{organization}/roles', [CollectionRoleController::class, 'assignToOrganizationRoles']);
        Route::delete('collections/{collection}/organizations/{organization}/roles/{role}', [CollectionRoleController::class, 'removeFromOrganizationRole']);
});
