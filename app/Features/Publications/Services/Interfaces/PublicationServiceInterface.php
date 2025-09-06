<?php

namespace App\Features\Publications\Services\Interfaces;

use App\Features\Publications\Models\Publication;
use Illuminate\Pagination\LengthAwarePaginator;

interface PublicationServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload): Publication;

    public function storeDraft(array $payload): Publication;

    public function update(array $payload, Publication $publication): Publication;

    public function setStatus(string $status, Publication $publication): Publication;

    public function share(Publication $publication, array $payload): void;

    public function download(Publication $publication);
}