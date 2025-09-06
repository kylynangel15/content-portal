<?php

namespace App\Features\Notifications\Services\Interfaces;

use App\Features\Users\Models\User;

interface NotificationServiceInterface
{
    public function getAll(array $parameters);

    public function getRead(array $parameters);

    public function getUnread(array $parameters);

    public function markOneAsRead(User $user, string $notificationId);

    public function markAllAsRead(User $user);
}