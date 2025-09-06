<?php

namespace Tests\Feature\API\V1\Users;

use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DestroyUserTest extends TestCase
{
    public function test_admin_user_can_delete_an_existing_user()
    {
        $user = $this->actingAsAdminUser();
        $newUser = User::factory()->create();

        $response = $this->deleteJson("/api/v1/users/{$newUser->id}");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(204);

        $this->assertSoftDeleted('users', [
            'id' => $newUser->id
        ]);
    }

    public function test_admin_user_cannot_delete_a_nonexisting_user()
    {
        $user = $this->actingAsAdminUser();

        $response = $this->deleteJson("/api/v1/users/99999");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(404);
    }

    public function test_guest_cannot_delete_a_user()
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/v1/users/{$user->id}");

        $this->assertGuest();
        $response->assertStatus(401);
    }
}
