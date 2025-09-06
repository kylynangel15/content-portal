<?php

namespace Tests\Feature\API\V1\Users;

use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateUserTest extends TestCase
{
    public function test_admin_users_can_update_existing_users(): void
    {
        $user = $this->actingAsAdminUser();
        $newUser = User::factory()->create();

        $data = [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
        ];

        $response = $this->putJson("/api/v1/users/{$newUser->id}", $data);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);
    }

    public function test_guest_cannot_update_existing_users(): void
    {
        $newUser = User::factory()->create();
        $data = $newUser->toArray();

        $data = ['first_name' => 'Updated First Name'];

        $response = $this->putJson("/api/v1/users/{$newUser->id}", $data);

        $this->assertGuest();
        $response->assertStatus(401);
    }

    public function test_admin_user_cannot_update_existing_user_with_invalid_data(): void
    {
        $user = $this->actingAsAdminUser();
        $newUser = User::factory()->create();

        $response = $this->putJson("/api/v1/users/{$newUser->id}", []);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(422);
    }
}
