<?php

use App\Features\Departments\Controllers\DepartmentController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(TrimStrings::class)
    ->group(function () {
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');

    Route::apiResource('departments', DepartmentController::class)
        ->except('index')
        ->middleware('auth:sanctum');
});

