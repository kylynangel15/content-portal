<?php

use App\Features\Versions\Controllers\VersionController;
use Illuminate\Support\Facades\Route;

Route::post('versions/{version}/approve', [VersionController::class, 'approve']);
Route::post('versions/{version}/archive', [VersionController::class, 'archive']);
Route::post('versions/{version}/unarchive', [VersionController::class, 'unarchive']);
Route::put('versions/{version}', [VersionController::class, 'update']);
Route::delete('versions/{version}', [VersionController::class, 'destroy']);

Route::get('versions/{version}/renditions', [VersionController::class, 'renditions']);
Route::get('versions/{version}/renditions/latest', [VersionController::class, 'latestRendition']);
