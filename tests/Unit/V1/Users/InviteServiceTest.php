<?php

namespace Tests\Unit\V1\Users;

use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Events\UserAcceptedInvitationEvent;
use App\Features\Users\Jobs\SendUserInvitationMailJob;
use App\Features\Users\Models\User;
use App\Features\Users\Services\InviteService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\UnauthorizedException;
use Tests\TestCase;

class InviteServiceTest extends TestCase
{
    public function test_should_be_able_to_send_of_invitations(): void
    {
        Bus::fake();

        $users = User::factory()->count(5)->create([
            'status' => UserStatus::INVITE_NOT_SENT->value
        ]);

        $userIds = $users->pluck('id');

        foreach ($users as $user) {
            $this->assertDatabaseHas('users', [
                'email' => $user->email,
                'status' => UserStatus::INVITE_NOT_SENT->value,
            ]);
        }

        $inviteService = new InviteService();
        $inviteService->send($userIds);

        Bus::assertDispatched(SendUserInvitationMailJob::class);
    }

    public function test_should_be_able_to_generate_invite_tokens(): void
    {
        $user = User::factory()->create();

        $inviteService = new InviteService();
        $inviteService->updateUserWithInviteToken($user);

        $this->assertNotNull($user->account_setup_token);
        $this->assertNotNull($user->account_setup_token_expires_at);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
            'status' => UserStatus::INVITED->value,
        ]);
    }

    public function test_accept_invitation_with_valid_tokens(): void
    {
        Event::fake();

        $user = User::factory()->create();

        $inviteService = new InviteService();
        $inviteService->updateUserWithInviteToken($user);

        $inviteService->accept($user->account_setup_token);

        Event::assertDispatched(UserAcceptedInvitationEvent::class);
    }

    public function test_accept_should_throw_exception_if_given_invalid_tokens()
    {
        $invalidToken = 'invalid-token';

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage(__('exceptions.invites.invalid-token'));

        $inviteService = new InviteService();
        $inviteService->accept($invalidToken);
    }

    public function test_accept_should_throw_exception_if_token_given_is_expired()
    {
        $expiredToken = 'expired-token';

        $user = User::factory()->create([
            'account_setup_token' => $expiredToken,
            'account_setup_token_expires_at' => Carbon::now()->subWeek()
        ]);

        $this->expectException(UnauthorizedException::class);
        $this->expectExceptionMessage(__('exceptions.invites.expired-token'));

        $inviteService = new InviteService();
        $inviteService->accept($expiredToken);
    }
}
