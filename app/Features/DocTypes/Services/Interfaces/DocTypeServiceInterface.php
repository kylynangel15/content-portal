<?php

namespace App\Features\DocTypes\Services\Interfaces;

use App\Features\DocTypes\Models\DocType;

interface DocTypeServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload);

    public function update(array $payload, DocType $docType);
}