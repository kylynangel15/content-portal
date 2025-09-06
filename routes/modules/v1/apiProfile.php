<?php

use App\Features\Users\Controllers\ProfileController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::get('profile', [ProfileController::class, 'getCurrentUser']);
});

Route::post('auth/set-up-account', [ProfileController::class, 'setUpAccount']);