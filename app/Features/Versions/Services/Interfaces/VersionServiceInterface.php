<?php

namespace App\Features\Versions\Services\Interfaces;

use App\Features\Publications\Models\Publication;
use App\Features\Versions\Models\Version;
use DateTime;
use Illuminate\Pagination\LengthAwarePaginator;

interface VersionServiceInterface
{
    public function index(Publication $publication, array $parameters): LengthAwarePaginator;

    public function createNewVersion(Publication $publication, array $payload): Publication;

    public function updateCurrentVersion(Publication $publication, array $payload): Publication;

    public function renditions(Version $version, array $parameters): LengthAwarePaginator;

    public function approve(Version $version);

    public function schedule(Version $version, DateTime|string $date);

    public function current(Version $version);

    public function update(array $payload, Version $version);

    public function toggleArchive(Version $version, bool $isArchived = true);
}