<?php

namespace App\Features\Publications\Services\Interfaces;

interface FileUploadServiceInterface
{
    public function createMultipartUpload(array $payload);

    public function completeMultipartUpload(array $payload);
}