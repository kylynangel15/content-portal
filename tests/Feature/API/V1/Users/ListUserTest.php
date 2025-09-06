<?php

namespace Tests\Feature\API\V1\Users;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ListUserTest extends TestCase
{
    public function test_admin_user_can_view_all_user()
    {
        $user = $this->actingAsAdminUser();
        $response = $this->getJson("/api/v1/users");

        $this->assertAuthenticatedAs($user);
        $response->assertStatus(200);
    }

    public function test_guest_cannot_view_all_users()
    {
        $response = $this->getJson("/api/v1/users");

        $this->assertGuest();
        $response->assertStatus(401);
    }
}
