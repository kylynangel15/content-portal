<?php

use App\Features\Tocs\Controllers\TocController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::apiResource('publication/{publication}/tocs', TocController::class);
    });

