<?php

namespace Tests\Feature\API\V1\Users;

use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ShowUserTest extends TestCase
{
    public function test_admin_user_can_view_a_user()
    {
        $user = $this->actingAsAdminUser();
        $newUser = User::factory()->create();

        $response = $this->getJson("/api/v1/users/{$newUser->id}");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);
    }

    public function test_guest_cannot_view_a_user()
    {
        $newUser = User::factory()->create();

        $response = $this->getJson("/api/v1/users/{$newUser->id}");

        $this->assertGuest();
        $response->assertStatus(401);
    }
}
