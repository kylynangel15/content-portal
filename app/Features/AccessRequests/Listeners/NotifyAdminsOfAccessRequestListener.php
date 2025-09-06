<?php

namespace App\Features\AccessRequests\Listeners;

use App\Features\AccessRequests\Events\AccessRequestSubmittedEvent;
use App\Features\AccessRequests\Mail\AdminAccessRequestNotificationMail;
use App\Features\AccessRequests\Mail\UserAccessRequestMail;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class NotifyAdminsOfAccessRequestListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(AccessRequestSubmittedEvent $event): void
    {
        $admins = User::role(RolesEnum::IntelsatAdmin->value)->get();

        /** 
         * if the access request has specified the organization they want to be part of, then
         * only notify the admins under that organization
         */
        // commenting this since only Intelsat Admins can view the list of access requests on the frontend
        // if (! is_null($event->organization)) {
        //     $organizationId = $event->organization->id;
        //     $organization = Organization::findOrFail($organizationId);
        //     $admins = $organization->admins;
        // }

        foreach ($admins as $admin) {
            Mail::to($admin)->queue(new AdminAccessRequestNotificationMail($admin));
        }
    }
}
