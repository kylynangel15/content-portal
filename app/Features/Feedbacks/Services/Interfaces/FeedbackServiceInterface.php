<?php

namespace App\Features\Feedbacks\Services\Interfaces;

use Illuminate\Http\Request;

interface FeedbackServiceInterface
{
    public function send(Request $request): void;
}