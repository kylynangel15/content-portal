<?php

namespace Tests\Unit\V1\Feedbacks;

use App\Features\Feedbacks\Notifications\FeedbackNotification;
use App\Features\Feedbacks\Services\FeedbackService;
use App\Features\Roles\Models\Role;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class FeedbackServiceTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
    }

    private function service()
    {
        return new FeedbackService();
    }

    public function test_send_feedback_without_attachment()
    {
        $intelsatAdmin = $this->actingAsIntelsatAdmin();

        $request = Mockery::mock(Request::class);
        $request->shouldReceive('validated')->andReturn(['message' => 'Test']);
        $request->shouldReceive('hasFile')->with('attachment')->andReturn(false);

        Notification::fake();

        app()->call([$this->service(), 'send'], [
            'request' => $request
        ]);

        Notification::assertSentTo(
            [$intelsatAdmin],
            FeedbackNotification::class
        );
    }

    public function test_send_does_not_notify_when_no_superadmins()
    {
        User::factory()->create();

        $request = Mockery::mock(Request::class);
        $request->shouldReceive('validated')->andReturn(['message' => 'Test']);
        $request->shouldReceive('hasFile')->with('attachment')->andReturn(false);

        Notification::fake();

        app()->call([$this->service(), 'send'], [
            'request' => $request
        ]);

        Notification::assertNothingSent();
    }
}
