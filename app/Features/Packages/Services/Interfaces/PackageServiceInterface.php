<?php

namespace App\Features\Packages\Services\Interfaces;

use App\Features\Versions\Models\Version;

interface PackageServiceInterface
{
    public function parse(array $payload, Version $version);

    public function store(array $payload);
}