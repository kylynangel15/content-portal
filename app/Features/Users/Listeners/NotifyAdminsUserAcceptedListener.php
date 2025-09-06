<?php

namespace App\Features\Users\Listeners;

use App\Features\Users\Events\UserAcceptedInvitationEvent;
use App\Features\Users\Mail\AdminUserAcceptanceNotificationMail;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class NotifyAdminsUserAcceptedListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserAcceptedInvitationEvent $event): void
    {
        $admins = User::role('admin')->get();

        foreach ($admins as $admin) {
            Mail::to($admin)->queue(new AdminUserAcceptanceNotificationMail($event->user));
        }
    }
}
