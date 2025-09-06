<?php

use App\Features\Publications\Controllers\FileUploadController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::post('/file-uploads/create-multipart-upload', [FileUploadController::class, 'createMultipartUpload']);
        Route::post('/file-uploads/complete-multipart-upload', [FileUploadController::class, 'completeMultipartUpload']);
});
