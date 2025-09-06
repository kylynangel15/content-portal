<?php

namespace Tests\Unit\V1\Versions;

use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Models\Publication;
use App\Features\Users\Models\User;
use App\Features\Versions\Jobs\SendAdminVersionApprovedMailJob;
use App\Features\Versions\Jobs\SendAdminVersionScheduledMailJob;
use App\Features\Versions\Models\Version;
use App\Features\Versions\Services\VersionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class VersionServiceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private DocType $docType;

    private Publication $publication;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->docType = DocType::factory()->create();
        $this->publication = Publication::factory()->create();
    }

    private function service()
    {
        return new VersionService();
    }

    public function test_should_be_able_to_approve_version_and_set_as_current()
    {
        Queue::fake();

        $version = Version::factory()->create(['approved' => false]);

        $service = app(VersionService::class);
        $result = app()->call([$service, 'approve'], [
            'version' => $version
        ]);

        $this->assertTrue($result->approved);
        $this->assertTrue($result->is_current);

        Queue::assertPushed(SendAdminVersionApprovedMailJob::class, function ($job) use ($version) {
            return $job->version->id === $version->id;
        });
    }

    public function test_should_be_able_to_set_version_as_current()
    {
        $version1 = Version::factory()->create(['is_current' => false]);
        $version2 = Version::factory()->create(['is_current' => true]);

        $service = app(VersionService::class);
        $result = app()->call([$service, 'current'], [
            'version' => $version1
        ]);

        $this->assertFalse($version2->fresh()->is_current);
        $this->assertTrue($result->is_current);
    }

    public function test_should_be_able_to_schedule_version_approval()
    {
        Queue::fake();

        $version = Version::factory()->create();

        $payload = ['scheduled_at' => now()->addDays(1)];

        $service = app(VersionService::class);
        $result = app()->call([$service, 'update'], [
            'payload' => $payload, 
            'version' => $version
        ]);

        $this->assertEquals(
            $payload['scheduled_at']->toDateTimeString(), 
            $result->scheduled_at->toDateTimeString()
        );

        Queue::assertPushed(SendAdminVersionScheduledMailJob::class, function ($job) use ($version) {
            return $job->version->id === $version->id;
        });
    }

    public function test_should_be_able_to_archive_and_unarchive_version()
    {
        $version = Version::factory()->create(['archived' => false]);

        $service = app(VersionService::class);
        $result = app()->call([$service, 'toggleArchive'], [
            'version' => $version, 
            'isArchived' => true
        ]);

        $this->assertTrue($result->archived);

        $result = app()->call([$service, 'toggleArchive'], [
            'version' => $version, 
            'isArchived' => false
        ]);

        $this->assertFalse($result->archived);
    }
}
