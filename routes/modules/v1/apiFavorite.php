<?php

use App\Features\Favorites\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::get('favorites', [FavoriteController::class, 'index']);
Route::post('favorites/toggle', [FavoriteController::class, 'toggle']);