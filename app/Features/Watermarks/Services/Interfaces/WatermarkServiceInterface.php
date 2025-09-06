<?php

namespace App\Features\Watermarks\Services\Interfaces;

use App\Features\Watermarks\Models\Watermark;

interface WatermarkServiceInterface
{
    public function index(array $parameters);

    public function store(array $payload);

    public function update(array $payload, Watermark $watermark);

    public function delete(Watermark $watermark): bool;
}
