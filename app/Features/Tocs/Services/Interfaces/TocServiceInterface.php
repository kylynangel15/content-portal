<?php

namespace App\Features\Tocs\Services\Interfaces;

use App\Features\Publications\Models\Publication;
use App\Features\Tocs\Models\Toc;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TocServiceInterface
{
    public function index(Publication $publication, array $parameters): Collection|LengthAwarePaginator;

    public function store(array $payload): Toc;

    public function update(array $payload, Toc $toc): Toc;
}
