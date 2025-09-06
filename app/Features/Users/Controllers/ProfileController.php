<?php

namespace App\Features\Users\Controllers;

use App\Features\Users\Requests\SetUpAccountRequest;
use App\Features\Users\Services\Interfaces\ProfileServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class ProfileController extends BaseController
{
    public function __construct(
        private readonly ProfileServiceInterface $profileService
    ) {
    }

    public function getCurrentUser(Request $request)
    {
        $user = $this->profileService->getCurrentUser();

        return ResponseHelper::success($user);
    }

    public function setUpAccount(SetUpAccountRequest $request)
    {
        $this->profileService->setUpAccount($request->validated());

        return ResponseHelper::success([], __('profile.setup-successful'));
    }
}
