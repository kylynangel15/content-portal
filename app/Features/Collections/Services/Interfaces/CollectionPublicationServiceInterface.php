<?php

namespace App\Features\Collections\Services\Interfaces;

use App\Features\Publications\Models\Publication;
use App\Features\Collections\Models\Collection;

interface CollectionPublicationServiceInterface
{
    public function index(Collection $collection, array $parameters);

    public function sync(Collection $collection, array $payload, string $action = 'sync');
}
