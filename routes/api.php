<?php

use App\Features\Users\Controllers\UserController;
use App\Features\Auth\Controllers\AuthController;
use App\Features\Auth\Controllers\ForgotPasswordController;
use App\Features\Auth\Controllers\PermissionCheckController;
use App\Features\Caches\Controllers\CacheController;
use App\Features\DocTypes\Controllers\DocTypeController;
use App\Features\Feedbacks\Controllers\FeedbackController;
use App\Features\Users\Controllers\BulkImportController;
use App\Features\Users\Controllers\InviteController;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Support\Facades\Route;

// Include Package Parser routes
require_once base_path('routes/modules/v1/apiPackageParser.php');

Route::middleware(['throttle:1000,1', TrimStrings::class])->group(function () {
    Route::get('/clear-cache/{key}', [CacheController::class, 'index']);
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');
    Route::get('/activity-logs/{key}', [ActivityLogController::class, 'getRenditionPageAssetsLogs']);

    Route::prefix('v1')->name('v1.')->group(function () {
        Route::group(['middleware' => ['auth:sanctum']], function () {
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('/check-permission', [AuthController::class, 'checkPermission'])->name('check-permission');
            Route::post('/check-module-permission', [PermissionCheckController::class, 'check'])->name('check-module-permission');

            Route::post('invites/send', [InviteController::class, 'send']);
            Route::post('invites/accept/{token}', [InviteController::class, 'accept']);

            Route::apiResource('doc-types', DocTypeController::class);

            Route::post('bulk-import-users', [BulkImportController::class, 'import']);


            require_once base_path('routes/modules/v1/apiFavorite.php');
            require_once base_path('routes/modules/v1/apiVersion.php');
        });

        Route::withoutMiddleware(['auth:sanctum'])->middleware(['throttle:100,10'])->name('auth.')->group(function () {
            Route::post('login', [AuthController::class, 'login'])->name('login');
        });

        Route::post('feedbacks', [FeedbackController::class, 'send']);

        require_once base_path('routes/modules/v1/apiProfile.php');
        require_once base_path('routes/modules/v1/apiUsers.php');
        require_once base_path('routes/modules/v1/apiPublication.php');
        require_once base_path('routes/modules/v1/apiCollection.php');
        require_once base_path('routes/modules/v1/apiRole.php');
        require_once base_path('routes/modules/v1/apiWatermark.php');
        require_once base_path('routes/modules/v1/apiDepartments.php');
        require_once base_path('routes/modules/v1/apiNotifications.php');
        require_once base_path('routes/modules/v1/apiOrganizations.php');
        require_once base_path('routes/modules/v1/apiToc.php');
        require_once base_path('routes/modules/v1/apiFileUploads.php');
    });
});

require_once base_path('routes/modules/v1/apiAccessRequest.php');
