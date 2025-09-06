<?php

namespace App\Features\Users\Services;

use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Events\UserAcceptedInvitationEvent;
use App\Features\Users\Jobs\SendUserInvitationMailJob;
use App\Features\Users\Mail\InviteUserMail;
use App\Features\Users\Models\User;
use App\Features\Users\Services\Interfaces\InviteServiceInterface;
use Carbon\Carbon;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\UnauthorizedException;

class InviteService implements InviteServiceInterface
{
    public function send(Collection $userIds)
    {
        $users = User::whereIn('id', $userIds->toArray())->get();

        $users->each(function ($user) {
            SendUserInvitationMailJob::dispatch($user);

            $this->updateUserWithInviteToken($user);
        });

        return $users;
    }

    public function updateUserWithInviteToken(User $user)
    {
        $inviteToken = $this->generateInviteToken();

        $user->update([
            'account_setup_token' => $inviteToken['token'],
            'account_setup_token_expires_at' => $inviteToken['expiration'],
            'status' => UserStatus::INVITED->value,
        ]);
    }

    private function generateInviteToken(): array
    {
        $inviteToken = Str::random(32);
        $inviteTokenExpiration = Carbon::now()->addWeek();

        return [
            'token' => $inviteToken,
            'expiration' => $inviteTokenExpiration,
        ];
    }

    public function accept(string $token)
    {
        $user = User::where('account_setup_token', $token)->first();

        if (! $user) {
            throw new UnauthorizedException(__('exceptions.invites.invalid-token'));
        }

        if (Carbon::parse($user->account_setup_token_expires_at)->isPast()) {
            throw new UnauthorizedException(__('exceptions.invites.expired-token'));
        }

        $user->update([
            'account_setup_token' => null,
            'account_setup_token_expires_at' => null,
            'status' => UserStatus::ACCEPTED->value,
        ]);

        event(new UserAcceptedInvitationEvent($user));

        return $user;
    }
}