<?php

namespace App\Features\Auth\Services;

use App\Features\Auth\Services\Interfaces\ForgotPasswordServiceInterface;
use App\Features\Users\Models\User;
use App\Logger\SpatieLogger;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ForgotPasswordService implements ForgotPasswordServiceInterface
{
    public function sendResetLinkEmail(array $payload): string
    {
        ResetPassword::createUrlUsing(function (User $user, string $token) {
            $query = $this->getQueryParams($user, $token);
            return config('app.frontend_url') . "/reset-password?{$query}";
        });

        return Password::sendResetLink($payload);
    }

    private function getQueryParams(User $user, string $token): string
    {
        return http_build_query([
            'token' => $token,
            'email' => $user?->email,
        ]);
    }

    public function resetPassword(array $payload): string
    {
        return Password::reset(
            $this->filterCredentials($payload),
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password)])
                    ->save();

                SpatieLogger::log(
                    $user,
                    'users.password-changed',
                    'user has changed their password via forgot password'
                );
            }
        );
    }

    private function filterCredentials(array $payload): array
    {
        $keys = [
            "email" => true, 
            "password" => true, 
            "password_confirmation" => true, 
            "token" => true
        ];

        return array_intersect_key($payload, $keys);
    }
}
