<?php

namespace Tests\Feature\API\V1\Departments;

use App\Features\Departments\Models\Department;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ListDepartmentTest extends TestCase
{
    public function test_admin_user_can_view_all_department()
    {
        $user = $this->actingAsAdminUser();
        $response = $this->getJson("/api/v1/departments");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);
    }

    public function test_guest_cannot_view_all_departments()
    {
        $response = $this->getJson("/api/v1/departments");

        $this->assertGuest();
        $response->assertStatus(401);
    }
}
