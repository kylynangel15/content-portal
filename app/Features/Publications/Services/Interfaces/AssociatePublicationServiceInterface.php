<?php

namespace App\Features\Publications\Services\Interfaces;

use App\Features\Publications\Models\Publication;

interface AssociatePublicationServiceInterface
{
    public function index(Publication $publication, array $parameters);

    public function sync(Publication $publication, string $action = 'sync', array $parameters);
}