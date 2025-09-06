<?php

namespace App\Features\Users\Listeners;

use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Events\UserInvitedEvent;
use App\Features\Users\Mail\UserInvitationMail;
use App\Logger\SpatieLogger;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendUserInvitationMailListener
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
    public function handle(UserInvitedEvent $event): void
    {
        $user = $event->user;

        $user->update([
            'status' => UserStatus::INVITED->value,
            'account_setup_token' => Str::random(64),
            'account_setup_token_expires_at' => Carbon::now()->addWeek(),
        ]);

        Mail::to($user)->queue(new UserInvitationMail($user->refresh()));

        SpatieLogger::log(
            $user,
            'users.sent-user-invitation-mail',
            'user has been sent an user invitation mail',
            $user->toArray(),
        );
    }
}
