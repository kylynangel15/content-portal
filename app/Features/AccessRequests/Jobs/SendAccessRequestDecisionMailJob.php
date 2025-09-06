<?php

namespace App\Features\AccessRequests\Jobs;

use App\Features\AccessRequests\Mail\AccessRequestApprovedMail;
use App\Features\AccessRequests\Mail\AccessRequestRejectedMail;
use App\Features\Users\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendAccessRequestDecisionMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user, 
        public bool $isRejected = true,
        public array $payload,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $mail = $this->isRejected
            ? new AccessRequestRejectedMail(
                $this->user,
                $this->payload['subject'],
                $this->payload['message']
            )
            : new AccessRequestApprovedMail($this->user);

        Mail::to($this->user)->queue($mail);
    }
}
