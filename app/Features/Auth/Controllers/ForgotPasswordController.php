<?php

namespace App\Features\Auth\Controllers;

use App\Features\Auth\Services\Interfaces\ForgotPasswordServiceInterface;
use App\Http\Helpers\ResponseHelper;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\SendResetLinkRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends BaseController
{
    public function __construct(
        private readonly ForgotPasswordServiceInterface $forgotPasswordService
    ) {
    }

    public function sendResetLinkEmail(SendResetLinkRequest $request)
    {
        $status = $this->forgotPasswordService->sendResetLinkEmail($request->validated());

        return $this->generateResponse($status, Password::RESET_LINK_SENT);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = $this->forgotPasswordService->resetPassword($request->validated());

        return $this->generateResponse($status, Password::PASSWORD_RESET);
    }

    private function generateResponse(string $status, string $successStatus)
    {
        $isSuccessful = $status === $successStatus;
        $statusCode = $isSuccessful ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST;

        return ResponseHelper::success([], __($status), $statusCode);
    }
}
