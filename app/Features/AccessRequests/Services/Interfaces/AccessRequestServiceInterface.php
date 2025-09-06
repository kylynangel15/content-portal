<?php

namespace App\Features\AccessRequests\Services\Interfaces;

use App\Features\Users\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AccessRequestServiceInterface
{
    public function list(array $parameters);

    public function getOrganizations(array $parameters): LengthAwarePaginator;

    public function handle(array $payload);

    public function decision(User $user, string $decision, array $payload);
}