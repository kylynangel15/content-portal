<?php

namespace Tests\Feature\API\V1\AccessRequests;

use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AccessRequestTest extends TestCase
{
    protected function setUp(): void
    {
        $this->markTestSkipped('Exclude these feature tests for now.');
    }

    public function test_user_should_be_able_to_accept_or_deny_access_requests(): void
    {
        $user = $this->actingAsSanctumUser();

        $decision = 'accept';
        $userAccessRequest = User::factory()->create([
            'status' => UserStatus::REQUESTED->value
        ]);

        $response = $this->postJson("/api/v1/access-requests/{$userAccessRequest->id}/{$decision}");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);

        $this->assertDatabaseHas('users', [
            'email' => $userAccessRequest->email,
            'status' => 'accept',
        ]);

        $this->assertDatabaseMissing('users', [
            'email' => $userAccessRequest->email,
            'status' => 'request',
        ]);
    }

    public function test_user_should_not_be_able_to_accept_or_deny_active_user(): void
    {
        $user = $this->actingAsSanctumUser();

        $decision = 'accept';
        $userAccessRequest = User::factory()->create([
            'status' => UserStatus::APPROVED->value
        ]);

        $response = $this->postJson("/api/v1/access-requests/{$userAccessRequest->id}/{$decision}");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(409);
    }

    public function test_guest_can_send_a_access_request(): void
    {
        $data = [
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'email' => 'request@access.com'
        ];

        $response = $this->postJson("/api/v1/access-requests", $data);
        $response->assertStatus(201);

        $this->assertDatabaseHas('users', [
            'email' => $data['email'],
            'status' => 'request',
        ]);
    }
}
