<?php

use App\Http\Controllers\SampleController;
use Illuminate\Support\Facades\Route;

// Package Parser routes
Route::get('/sample', [SampleController::class, 'index']);
Route::get('/sample/{id}', [SampleController::class, 'show']);
Route::post('/initiate-multipart-upload', [SampleController::class, 'initiateMultipartUpload']);
Route::post('/generate-presigned-url', [SampleController::class, 'generatePresignedUrl']);
