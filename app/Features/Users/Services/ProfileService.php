<?php

namespace App\Features\Users\Services;

use App\Features\Users\Services\Interfaces\ProfileServiceInterface;
use App\Features\Roles\Services\Interfaces\ModulePermissionServiceInterface;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use App\Logger\SpatieLogger;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProfileService implements ProfileServiceInterface
{
    public function __construct(
        private readonly ModulePermissionServiceInterface $modulePermissionService
    ) {
    }

    public function getCurrentUser(): User
    {
        $user = Auth::user();

        $token = $user->currentAccessToken();

        $user->token_expiration = $token->expires_at;
        $user->load(['department', 'roles', 'organizations']);

        // Get permissions grouped by module
        $permissionsByModule = $this->modulePermissionService->getUserPermissionsByModule($user);
        $user->permissions_by_module = $permissionsByModule;

        $user->makeHidden([
            'account_setup_token',
            'account_setup_token_expires_at',
            'email_verified_at',
            'created_at',
            'updated_at',
            'deleted_at',
        ]);

        return $user;
    }

    /**
     * This method handles password setup for both approved access request and invited users via import
     * 
     * @param $payload
     * @return bool
     */
    public function setUpAccount(array $payload): bool
    {
        $user = User::where('account_setup_token', $payload['token'])->first();

        if (! $user) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, __('exceptions.account-setup.invalid-token'));
        }

        if ($user->account_setup_token_expires_at && $user->account_setup_token_expires_at->isPast()) {
            throw new HttpException(Response::HTTP_GONE, __('exceptions.account-setup.expired-token'));
        }

        /** handle invited users; for approved access request their status is handled onhandleAccessRequestDecision method */
        if ($user->status === UserStatus::INVITED->value) {
            $user->status = UserStatus::ACCEPTED->value;
        }

        $user->password = Hash::make($payload['password']);
        $user->account_setup_token = null;
        $user->account_setup_token_expires_at = null;
        $user->email_verified_at = Carbon::now();
        $user->save();

        SpatieLogger::log(
            $user,
            'users.account-set-up',
            'user has finished setting up their account',
            $user->toArray(),
        );

        return true;
    }
}
