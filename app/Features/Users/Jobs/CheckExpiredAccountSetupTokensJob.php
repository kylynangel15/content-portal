<?php

namespace App\Features\Users\Jobs;

use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckExpiredAccountSetupTokensJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $expiredTokens = User::whereNotNull('account_setup_token')
            ->where('account_setup_token_expires_at', '<', Carbon::now())
            ->get();

        foreach ($expiredTokens as $user) {
            $user->account_setup_token = null;
            $user->account_setup_token_expires_at = null;
            $user->status = UserStatus::EXPIRED->value;
            $user->save();
        }
    }
}
