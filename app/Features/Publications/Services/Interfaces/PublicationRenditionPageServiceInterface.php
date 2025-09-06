<?php

namespace App\Features\Publications\Services\Interfaces;

use App\Features\Publications\Models\Publication;
use Illuminate\Pagination\LengthAwarePaginator;

interface PublicationRenditionPageServiceInterface
{
    public function index(Publication $publication, array $parameters);

    public function search(Publication $publication, array $parameters): LengthAwarePaginator;
}