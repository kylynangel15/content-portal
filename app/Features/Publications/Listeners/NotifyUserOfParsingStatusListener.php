<?php

namespace App\Features\Publications\Listeners;

use App\Features\Publications\Notifications\PublicationParsingSuccessNotification;
use App\Features\Publications\Notifications\PublicationParsingFailureNotification;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use Shakewellagency\ContentPortalPdfParser\Events\ParsingFailedEvent;
use Shakewellagency\ContentPortalPdfParser\Events\ParsingFinishedEvent;

class NotifyUserOfParsingStatusListener
{
    /**
     * Handle the event.
     */
    public function handle(ParsingFinishedEvent|ParsingFailedEvent $event): void
    {
        $user = User::find(Auth::id());

        if (! $user) return;

        $publication = $event->version->publication;

        if (! $publication) return;

        if ($event instanceof ParsingFinishedEvent) {
            $user->notify(new PublicationParsingSuccessNotification($publication));
            return;
        }

        $user->notify(new PublicationParsingFailureNotification($publication));
    }
}
