<?php

namespace App\Features\Favorites\Services\Interfaces;

interface FavoriteServiceInterface
{
    public function index(array $parameters);

    public function toggle(array $payload);
}