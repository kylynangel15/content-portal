<?php

namespace App\Features\DocTypes\Services;

use App\Features\DocTypes\Models\DocType;
use App\Features\DocTypes\Services\Interfaces\DocTypeServiceInterface;
use App\Http\Helpers\SearchModelHelper;

class DocTypeService implements DocTypeServiceInterface
{
    public function index(array $parameters)
    {
        $parameters['per_page'] = $parameters['per_page'] ?? 100;
        return SearchModelHelper::getResults(DocType::query(), $parameters);
    }

    public function store(array $payload)
    {
        $docType = DocType::create($payload);

        return $docType;
    }

    public function update(array $payload, DocType $docType)
    {
        $docType = $docType->update($payload);

        return $docType;
    }
}