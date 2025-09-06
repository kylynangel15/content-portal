<?php

namespace Tests\Feature\API\V1\Departments;

use App\Features\Departments\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DestroyDepartmentTest extends TestCase
{
    public function test_admin_user_can_delete_a_department()
    {
        $user = $this->actingAsAdminUser();
        $department = Department::factory()->create();

        $response = $this->deleteJson("/api/v1/departments/{$department->id}");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(204);

        $this->assertSoftDeleted('departments', [
            'id' => $department->id
        ]);
    }

    public function test_admin_user_cannot_delete_a_nonexisting_department()
    {
        $user = $this->actingAsAdminUser();

        $response = $this->deleteJson("/api/v1/departments/99999");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(404);
    }

    public function test_guest_cannot_delete_a_department()
    {
        $department = Department::factory()->create();

        $response = $this->getJson("/api/v1/departments/{$department->id}");

        $this->assertGuest();
        $response->assertStatus(401);
    }
}
