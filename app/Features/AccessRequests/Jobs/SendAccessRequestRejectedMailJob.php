<?php

namespace App\Features\AccessRequests\Jobs;

use App\Features\AccessRequests\Mail\AccessRequestApprovedMail;
use App\Features\AccessRequests\Mail\AccessRequestRejectedMail;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendAccessRequestRejectedMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
        public array $payload,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user)->queue(new AccessRequestRejectedMail(
            $this->user,
            $this->payload['subject'],
            $this->payload['message']
        ));
    }
}
