<?php

namespace App\Features\Versions\Jobs;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Versions\Mail\AdminVersionScheduledApprovalMail;
use App\Features\Versions\Models\Version;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendAdminVersionScheduledMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Version $version
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $admins = User::role(RolesEnum::IntelsatAdmin->value)->get();

        foreach ($admins as $admin) {
            Mail::to($admin)->queue(new AdminVersionScheduledApprovalMail($this->version));
        }
    }
}
