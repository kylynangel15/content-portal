<?php

namespace Tests\Feature\API\V1\Users;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StoreUserTest extends TestCase
{
    public function test_admin_users_can_create_new_users(): void
    {
        $user = $this->actingAsAdminUser();

        $data = [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'role' => 'user',
        ];

        $response = $this->postJson('/api/v1/users', $data);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(201);
    }

    public function test_guest_cannot_create_new_users(): void
    {
        $data = [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'role' => 'user',
        ];

        $response = $this->postJson('/api/v1/users', $data);

        $this->assertGuest();
        $response->assertStatus(401);
    }

    public function test_admin_user_cannot_create_new_department_without_name(): void
    {
        $user = $this->actingAsAdminUser();

        $response = $this->postJson('/api/v1/users', []);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(422);
    }
}
