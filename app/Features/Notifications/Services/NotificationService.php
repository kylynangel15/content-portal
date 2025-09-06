<?php

namespace App\Features\Notifications\Services;

use App\Features\Notifications\Services\Interfaces\NotificationServiceInterface;
use App\Features\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

class NotificationService implements NotificationServiceInterface
{
    public function getAll(array $parameters)
    {
        return $this->paginateNotifications('all', $parameters);
    }

    public function getRead(array $parameters)
    {
        return $this->paginateNotifications('read', $parameters);
    }

    public function getUnread(array $parameters)
    {
        return $this->paginateNotifications('unread', $parameters);
    }

    private function paginateNotifications(string $type, array $parameters)
    {
        $user = Auth::user();

        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);

        return match ($type) {
            'read' => $user->readNotifications()->paginate($perPage, ['*'], 'page', $currentPage),
            'unread' => $user->unreadNotifications()->paginate($perPage, ['*'], 'page', $currentPage),
            default => $user->notifications()->paginate($perPage, ['*'], 'page', $currentPage),
        };
    }

    public function markOneAsRead(User $user, string $notificationId): void
    {
        $notification = $user->notifications()->where('id', $notificationId)->first();

        if (! $notification) {
            throw new HttpException(Response::HTTP_NOT_FOUND);
        }

        $notification->markAsRead();

        return;
    }

    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications->markAsRead();

        return;
    }
}