<?php

namespace App\Features\Users\Listeners;

use App\Features\Users\Events\UserAcceptedInvitationEvent;
use App\Features\Users\Mail\WelcomeNotificationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendWelcomeMailListener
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
        Mail::to($event->user)->queue(new WelcomeNotificationMail($event->user));
    }
}
