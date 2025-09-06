<?php

namespace App\Features\Auth\Services\Interfaces;

interface ForgotPasswordServiceInterface
{
    public function sendResetLinkEmail(array $payload);

    public function resetPassword(array $payload);
}