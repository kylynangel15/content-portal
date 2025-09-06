<?php

namespace App\Features\Feedbacks\Controllers;

use App\Features\Feedbacks\Requests\FeedbackSendRequest;
use App\Features\Feedbacks\Services\Interfaces\FeedbackServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class FeedbackController extends BaseController
{
    public function __construct(
        private readonly FeedbackServiceInterface $feedbackService
    ) {
    }

    public function send(FeedbackSendRequest $request)
    {
        $this->feedbackService->send($request);

        return ResponseHelper::success([], __('feedbacks.sent'));
    }
}
