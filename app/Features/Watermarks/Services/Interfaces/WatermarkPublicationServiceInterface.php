<?php

namespace App\Features\Watermarks\Services\Interfaces;

use App\Features\Publications\Models\Publication;
use App\Features\Watermarks\Models\Watermark;

interface WatermarkPublicationServiceInterface
{
    public function index(Watermark $watermark, array $parameters);

    public function sync(Watermark $watermark, array|Publication $publications, string $action = 'sync');
}