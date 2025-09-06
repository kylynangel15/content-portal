<?php

use App\Features\Packages\Controllers\ParsePackageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('packages')->group(function () {
    Route::post('/parse', [ParsePackageController::class, 'parse']);
    Route::get('/show', [ParsePackageController::class, 'show']);
    Route::get('/cover-photo', [ParsePackageController::class, 'coverPhoto']);
});
