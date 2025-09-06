<?php

namespace App\Features\AccessRequests\Listeners;

use App\Features\AccessRequests\Events\AccessRequestSubmittedEvent;
use App\Features\AccessRequests\Mail\UserAccessRequestConfirmationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendAccessRequestConfirmationToUserListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(AccessRequestSubmittedEvent $event): void
    {
        Mail::to($event->user)->queue(new UserAccessRequestConfirmationMail($event->user));
    }
}
