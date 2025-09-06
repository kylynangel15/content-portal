<?php

namespace App\Features\Organizations\Services\Interfaces;

use App\Features\Organizations\Models\Organization;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrganizationServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload): Organization;

    public function update(array $payload, Organization $organization): Organization;
}