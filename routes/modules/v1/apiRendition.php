<?php

use App\Features\Renditions\Controllers\RenditionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('renditions', RenditionController::class);

Route::get('renditions/{rendition}/rendition-pages', [RenditionController::class, 'index']);
Route::get('renditions/{rendition}/rendition-pages/{renditionPage}', [RenditionController::class, 'show']);

Route::put('renditions/{rendition}/cover-photos', [RenditionController::class, 'updateCoverPhoto']);
