<?php

namespace Tests\Feature\API\V1\Departments;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CreateDepartmentTest extends TestCase
{
    public function test_admin_users_can_create_new_departments(): void
    {
        $user = $this->actingAsAdminUser();

        $data = [
            'name' => 'Auth Department',
        ];

        $response = $this->postJson('/api/v1/departments', $data);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(201);
    }

    public function test_guest_cannot_create_new_departments(): void
    {
        $data = [
            'name' => 'Guest Department',
        ];

        $response = $this->postJson('/api/v1/departments', $data);

        $this->assertGuest();
        $response->assertStatus(401);
    }

    public function test_admin_user_cannot_create_new_department_without_name(): void
    {
        $user = $this->actingAsAdminUser();

        $response = $this->postJson('/api/v1/departments', []);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(422);
    }

}
