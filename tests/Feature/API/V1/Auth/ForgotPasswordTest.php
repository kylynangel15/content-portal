<?php

namespace Tests\Feature\API\V1\Auth;

use App\Features\Users\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    public function test_it_sends_password_reset_email_to_valid_user()
    {
        Notification::fake();

        $user = User::factory()->create();
        $response = $this->postJson('/api/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'succeed' => true,
                    'message' => __('passwords.sent'),
                ]);

        Notification::assertSentTo(
            [$user],
            ResetPassword::class,
            function ($notification, $channels) use ($user) {
                $resetUrl = url(config('app.frontend_url') . "/reset-password/{$notification->token}?email={$user->email}");
                return str_contains($resetUrl, $notification->token);
            }
        );
    }

    public function test_it_does_not_send_email_to_invalid_user()
    {
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'invalid@user.com'
        ]);

        $response->assertStatus(400)
                ->assertJson([
                    'succeed' => false,
                    'message' => __('passwords.user')
                ]);
    }

    public function test_it_resets_password_with_valid_token()
    {
        Notification::fake();

        $user = User::factory()->create();
        $this->postJson('/api/forgot-password', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo(
            [$user],
            ResetPassword::class,
            function ($notification, $channels) use (&$token) {
                $token = $notification->token;
                return true;
            }
        );

        $response = $this->postJson('/api/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'succeed' => true,
                    'message' => __('passwords.reset'),
                ]);

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }
}
