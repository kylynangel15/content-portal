<?php

namespace App\Features\Renditions\Services\Interfaces;

use App\Features\Renditions\Models\Rendition;
use App\Features\Renditions\Models\RenditionPage;

interface RenditionPageServiceInterface
{
    public function index(array $parameters, Rendition $rendition);

    public function show(RenditionPage $renditionPage);
}