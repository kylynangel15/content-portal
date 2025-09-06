<?php

namespace App\Features\Versions\Jobs;

use App\Features\Versions\Models\Version;
use App\Features\Versions\Services\VersionService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckVersionsScheduledForApprovalJob implements ShouldQueue
{
    use Queueable;

    private VersionService $versionService;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->versionService = new VersionService();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $versions = Version::whereNotNull('scheduled_at')
            ->where('approved', false)
            ->where('scheduled_at', '>=', Carbon::now())
            ->get();

        foreach ($versions as $version) {
            $this->versionService->approve($version);
        }
    }
}
