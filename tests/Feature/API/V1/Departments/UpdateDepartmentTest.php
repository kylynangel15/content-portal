<?php

namespace Tests\Feature\API\V1\Departments;

use App\Features\Departments\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UpdateDepartmentTest extends TestCase
{
    public function test_admin_users_can_update_existing_departments(): void
    {
        $user = $this->actingAsAdminUser();
        $department = Department::factory()->create();

        $data = [
            "name" => 'Updated Department',
        ];

        $response = $this->putJson("/api/v1/departments/{$department->id}", $data);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);
    }

    public function test_guest_cannot_update_existing_departments(): void
    {
        $department = Department::factory()->create();

        $data = [
            'name' => 'Update Guest Department',
        ];

        $response = $this->putJson("/api/v1/departments/{$department->id}", $data);

        $this->assertGuest();
        $response->assertStatus(401);
    }

    public function test_admin_user_cannot_update_existing_department_without_name(): void
    {
        $user = $this->actingAsAdminUser();
        $department = Department::factory()->create();

        $response = $this->putJson("/api/v1/departments/{$department->id}", []);

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(422);
    }

}
