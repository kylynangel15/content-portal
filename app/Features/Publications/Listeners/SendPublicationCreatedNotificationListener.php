<?php

namespace App\Features\Publications\Listeners;

use App\Features\Publications\Events\PublicationCreatedEvent;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Notifications\PublicationCreatedNotification;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendPublicationCreatedNotificationListener
{
    public Publication $publication;

    /**
     * Handle the event.
     */
    public function handle(PublicationCreatedEvent $event): void
    {
        $this->publication = $event->publication;

        foreach ($this->publication->collections as $key => $collection) {
            foreach ($collection->organizations as $key => $organization) {
                $this->notifyUsers($organization->users);
            }
        }

        /** also notify intelsat admins */
        $intelsatAdmins = User::role(RolesEnum::IntelsatAdmin->value)->get();
        $this->notifyUsers($intelsatAdmins);
    }

    private function notifyUsers(Collection $users): void
    {
        Notification::send($users, new PublicationCreatedNotification($this->publication));
    }
}
