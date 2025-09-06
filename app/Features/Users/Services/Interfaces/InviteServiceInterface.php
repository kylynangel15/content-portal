<?php

namespace App\Features\Users\Services\Interfaces;

use Illuminate\Support\Collection;

interface InviteServiceInterface
{
    public function send(Collection $userIds);

    public function accept(string $token);
}