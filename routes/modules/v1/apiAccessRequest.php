<?php

use App\Features\Packages\Controllers\ParsePackageController;
use App\Features\AccessRequests\Controllers\AccessRequestController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(TrimStrings::class)
    ->prefix('v1/access-requests')
    ->name('v1.access-requests.')
    ->group(function () {
        Route::middleware(['throttle:1000,1'])->group(function () {
            Route::post('/', [AccessRequestController::class, 'handle'])->name('handle');
        });

        Route::group(['middleware' => ['auth:sanctum']], function () {
            Route::get('/', [AccessRequestController::class, 'list'])->name('list');
            Route::post('/approve/{user}', [AccessRequestController::class, 'approve'])->name('approve');
            Route::post('/reject/{user}', [AccessRequestController::class, 'reject'])->name('reject');
        });

        Route::get('/organizations', [AccessRequestController::class, 'getOrganizations'])->name('organizations');
});
