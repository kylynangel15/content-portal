<?php

use App\Features\Watermarks\Controllers\WatermarkController;
use App\Features\Watermarks\Controllers\WatermarkPublicationController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::apiResource('watermarks', WatermarkController::class);

        Route::get('watermarks/{watermark}/publications', [WatermarkPublicationController::class, 'index']);
        Route::post('watermarks/{watermark}/publications/{publication}/{action}', [WatermarkPublicationController::class, 'toggle']);
});
