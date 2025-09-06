<?php

use App\Features\Publications\Controllers\AssociatePublicationController;
use App\Features\Publications\Controllers\PublicationController;
use App\Features\Publications\Controllers\PublicationRenditionPageController;
use App\Features\Publications\Controllers\PublicationVersionController;
use App\Features\Supersedes\Controllers\SupersedeController;
use App\Features\Versions\Controllers\VersionController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::get('publications/search', [PublicationController::class, 'search']);

        Route::post('publications/draft', [PublicationController::class, 'storeDraft']);
        Route::apiResource('publications', PublicationController::class);

        Route::put('publications/{publication}/draft', [PublicationController::class, 'draft']);
        Route::put('publications/{publication}/publish', [PublicationController::class, 'publish']);

        Route::post('publications/{publication}/share', [PublicationController::class, 'share']);

        Route::get('publications/{publication}/download', [PublicationController::class, 'download']);

        Route::get('publications/{publication}/versions', [VersionController::class, 'index']);
        Route::get('publications/{publication}/versions/current', [VersionController::class, 'getCurrentVersion']);

        Route::post('publications/{publication}/versions', [VersionController::class, 'createNewVersion']);
        Route::put('publications/{publication}/versions/current', [VersionController::class, 'updateCurrentVersion']);

        Route::get('publications/{publication}/associated-publications', [AssociatePublicationController::class, 'index']);
        Route::post('publications/{publication}/associated-publications/{action}', [AssociatePublicationController::class, 'handle']);

        Route::get('publications/{publication}/rendition-pages', [PublicationRenditionPageController::class, 'index']);
        Route::get('publications/{publication}/rendition-pages/search', [PublicationRenditionPageController::class, 'search']);

        Route::get('rendition-pages/{renditionPage}/preview', [PublicationRenditionPageController::class, 'preview']);
        Route::get('rendition-pages/{renditionPage}/extract', [PublicationRenditionPageController::class, 'extract']);


        Route::post('publications/supersede', [SupersedeController::class, 'store']);
});
