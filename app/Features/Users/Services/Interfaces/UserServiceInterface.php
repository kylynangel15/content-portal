<?php

namespace App\Features\Users\Services\Interfaces;

use App\Features\Users\Models\User;

interface UserServiceInterface
{
    public function getUsers(array $parameters);

    public function getAvailableUsers(array $parameters);

    public function getOrganizationUsers(array $parameters);

    public function getOrganizationAdmins(array $parameters);

    public function getIntelsatAdmins(array $parameters);

    public function store(array $payload);

    public function update(array $payload, User $user);
}
