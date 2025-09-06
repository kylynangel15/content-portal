<?php

namespace App\Features\Users\Services\Interfaces;

interface BulkImportServiceInterface
{
    public function import(array $payload);
}
