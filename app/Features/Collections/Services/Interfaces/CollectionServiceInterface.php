<?php

namespace App\Features\Collections\Services\Interfaces;

use App\Features\Collections\Models\Collection;

interface CollectionServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload);

    public function update(array $payload, Collection $collection);
}