<?php

namespace App\Features\Users\Services\Interfaces;

use App\Features\Users\Models\User;

interface ProfileServiceInterface
{
    public function getCurrentUser(): User;

    public function setUpAccount(array $payload): bool;
}