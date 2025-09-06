<?php

namespace App\Features\Notifications\Controllers;

use App\Features\Notifications\Requests\NotificationsIndexRequest;
use App\Features\Notifications\Resources\NotificationResource;
use App\Features\Notifications\Services\Interfaces\NotificationServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationServiceInterface $notificationService
    ) {
    }

    /**
     * Display all user notifications.
     */
    public function getNotifications(NotificationsIndexRequest $request)
    {
        $notifications = $this->notificationService->getAll($request->validated());

        return ResponseHelper::success(NotificationResource::collection($notifications));
    }

    /**
     * Display all user read notifications.
     */
    public function getReadNotifications(NotificationsIndexRequest $request)
    {
        $notifications = $this->notificationService->getRead($request->validated());

        return ResponseHelper::success(NotificationResource::collection($notifications));
    }

    /**
     * Display all user unread notifications.
     */
    public function getUnreadNotifications(NotificationsIndexRequest $request)
    {
        $notifications = $this->notificationService->getUnread($request->validated());

        return ResponseHelper::success(NotificationResource::collection($notifications));
    }

    /**
     * Mark given notification as read.
     */
    public function markAsRead(Request $request, string $notificationId)
    {
        $this->notificationService->markOneAsRead($request->user(), $notificationId);

        return ResponseHelper::success([], __('notifications.mark-as-read'));
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllAsRead(Request $request)
    {
        $this->notificationService->markAllAsRead($request->user());

        return ResponseHelper::success([], __('notifications.mark-all-as-read'));
    }
}
