<?php

namespace App\Features\AccessRequests\Listeners;

use App\Features\AccessRequests\Events\ApprovedAccessRequestEvent;
use App\Features\AccessRequests\Mail\AccessRequestApprovedMail;
use App\Logger\SpatieLogger;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendApprovedAccessRequestMailListener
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
    public function handle(ApprovedAccessRequestEvent $event): void
    {
        $user = $event->user;

        $user->update([
            'account_setup_token' => Str::random(64),
            'account_setup_token_expires_at' => Carbon::now()->addWeek(),
        ]);

        Mail::to($user)->queue(new AccessRequestApprovedMail($user->refresh()));

        SpatieLogger::log(
            $user,
            'users.sent-approved-request-access-mail',
            'user has been sent an approved request access mail',
            $user->toArray(),
        );
    }
}
