<?php

use App\Features\Notifications\Controllers\NotificationController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', TrimStrings::class])
    ->group(function () {
        Route::get('notifications', [NotificationController::class, 'getNotifications']);
        Route::get('notifications/read', [NotificationController::class, 'getReadNotifications']);
        Route::get('notifications/unread', [NotificationController::class, 'getUnreadNotifications']);
        Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead']);
});
