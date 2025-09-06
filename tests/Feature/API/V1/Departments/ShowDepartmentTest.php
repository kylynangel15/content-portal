<?php

namespace Tests\Feature\API\V1\Departments;

use App\Features\Departments\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ShowDepartmentTest extends TestCase
{
    public function test_admin_user_can_view_a_department()
    {
        $user = $this->actingAsAdminUser();
        $department = Department::factory()->create();

        $response = $this->getJson("/api/v1/departments/{$department->id}");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);
    }

    public function test_guest_cannot_view_a_department()
    {
        $department = Department::factory()->create();

        $response = $this->getJson("/api/v1/departments/{$department->id}");

        $this->assertGuest();
        $response->assertStatus(401);
    }
}
