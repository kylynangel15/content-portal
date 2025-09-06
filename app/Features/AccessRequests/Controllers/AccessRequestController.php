<?php

namespace App\Features\AccessRequests\Controllers;

use App\Features\AccessRequests\Controllers\BaseController;
use App\Features\AccessRequests\Enums\AccessRequestDecisionEnum;
use App\Features\AccessRequests\Enums\AccessRequestStatusEnum;
use App\Features\AccessRequests\Requests\AccessRequestApproveRequest;
use App\Features\AccessRequests\Requests\AccessRequestRejectRequest;
use App\Features\AccessRequests\Requests\HandleAccessRequest;
use App\Features\AccessRequests\Requests\ListAccessRequest;
use App\Features\AccessRequests\Requests\OrganizationsAccessRequest;
use App\Features\AccessRequests\Resources\AccessRequestResource;
use App\Features\AccessRequests\Services\Interfaces\AccessRequestServiceInterface;
use App\Features\Organizations\Resources\OrganizationResource;
use App\Features\Users\Models\User;
use App\Http\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AccessRequestController extends BaseController
{
    public function __construct(
        private readonly AccessRequestServiceInterface $AccessRequestService
    ) {
    }

    public function list(ListAccessRequest $request)
    {
        $users = $this->AccessRequestService->list($request->validated());

        return ResponseHelper::success(AccessRequestResource::collection($users));
    }

    public function getOrganizations(OrganizationsAccessRequest $request)
    {
        $organizations = $this->AccessRequestService->getOrganizations($request->validated());

        return ResponseHelper::success(OrganizationResource::collection($organizations));
    }

    public function handle(HandleAccessRequest $request)
    {
        $this->AccessRequestService->handle($request->validated());

        return ResponseHelper::success(
            message: __('access-requests.handle'), 
            status: Response::HTTP_CREATED
        );
    }

    public function approve(AccessRequestApproveRequest $request, User $user)
    {
        $this->AccessRequestService->decision($user, AccessRequestDecisionEnum::Approve->value, $request->validated());

        return ResponseHelper::success(message: __('access-requests.decision', ['status' => AccessRequestStatusEnum::Approved->value]));
    }

    public function reject(AccessRequestRejectRequest $request, User $user)
    {
        $this->AccessRequestService->decision($user, AccessRequestDecisionEnum::Reject->value, $request->validated());

        return ResponseHelper::success(message: __('access-requests.decision', ['status' => AccessRequestStatusEnum::Rejected->value]));
    }
}
