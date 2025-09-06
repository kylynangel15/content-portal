<?php

namespace App\Features\Publications\Services\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface PublicationSearchServiceInterface
{
    public function search(array $parameters): LengthAwarePaginator;
}