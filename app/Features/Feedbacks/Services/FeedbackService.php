<?php

namespace App\Features\Feedbacks\Services;

use App\Features\Feedbacks\Notifications\FeedbackNotification;
use App\Features\Feedbacks\Services\Interfaces\FeedbackServiceInterface;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class FeedbackService implements FeedbackServiceInterface
{
    public function send(Request $request): void
    {
        $intelsatAdmins = User::role(RolesEnum::IntelsatAdmin->value)->get();

        if (! $intelsatAdmins) return;

        $payload = $this->handleAttachment($request);
        Notification::send($intelsatAdmins, new FeedbackNotification($payload));
    }

    private function handleAttachment(Request $request)
    {
        $payload = $request->validated();

        if ($request->hasFile('attachment')) {
            $payload['attachment'] = $request->file('attachment')->store('feedback-attachments', 'public');
        }

        return $payload;
    }
}