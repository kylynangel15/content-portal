<?php

namespace App\Features\Users\Controllers;

use App\Features\Users\Requests\Invites\AcceptUserInviteRequest;
use App\Features\Users\Requests\Invites\SendUserInvitesRequest;
use App\Features\Users\Services\Interfaces\InviteServiceInterface;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class InviteController extends BaseController
{
    public function __construct(
        private readonly InviteServiceInterface $inviteService
    ) {
    }

    public function send(SendUserInvitesRequest $request)
    {
        $userIds = collect($request->users);
        $users = $this->inviteService->send($userIds);

        return ResponseHelper::success($users, __('users-management.sent', ['count' => count($userIds)]));
    }

    public function accept(AcceptUserInviteRequest $request, string $token)
    {
        $user = $this->inviteService->accept($token);

        return ResponseHelper::success($user, __('users-management.accepted'));
    }
}
