<?php

namespace Tests\Unit\V1\Users;

use App\Features\Organizations\Models\Organization;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use App\Features\Users\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    public function test_should_be_able_to_create_a_new_user(): void
    {
        $organization = Organization::factory()->create();

        $payload = [
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'email' => fake()->safeEmail,
            'role' => 'user',
            'organization_id' => $organization->id,
        ];

        $userService = new UserService();
        $result = $userService->store($payload);

        $this->assertDatabaseHas('users', [
            'email' => $payload['email'],
            'status' => UserStatus::INVITE_NOT_SENT->value,
        ]);
    }

    public function test_should_be_able_to_update_an_existing_user(): void
    {
        $email = 'initial@email.com';
        $user = User::factory()->create([
            'email' => $email,
            'status' => UserStatus::INVITE_NOT_SENT->value,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'status' => UserStatus::INVITE_NOT_SENT->value,
        ]);

        $data = ['email' => 'updated@email.com'];

        $userService = new UserService();
        $userService->update($data, $user);

        $this->assertDatabaseMissing('users', [
            'email' => $email,
            'status' => UserStatus::INVITE_NOT_SENT->value,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => $user->email,
            'status' => UserStatus::INVITE_NOT_SENT->value,
        ]);
    }
}
