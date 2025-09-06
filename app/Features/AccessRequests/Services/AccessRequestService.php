<?php

namespace App\Features\AccessRequests\Services;

use App\Features\AccessRequests\Enums\AccessRequestDecisionEnum;
use App\Features\AccessRequests\Enums\AccessRequestStatusEnum;
use App\Features\AccessRequests\Events\AccessRequestSubmittedEvent;
use App\Features\AccessRequests\Jobs\SendAccessRequestRejectedMailJob;
use App\Features\AccessRequests\Models\AccessRequest;
use App\Features\AccessRequests\Services\Interfaces\AccessRequestServiceInterface;
use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Enums\UserStatus;
use App\Features\AccessRequests\Events\ApprovedAccessRequestEvent;
use App\Features\Users\Models\User;
use App\Helpers\SyncModelsHelper;
use App\Http\Helpers\SearchModelHelper;
use App\Logger\SpatieLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AccessRequestService implements AccessRequestServiceInterface
{
    public function list(array $parameters)
    {
        $query = AccessRequest::query()
                    ->select('id', 'user_id', 'organization_id', 'message', 'status', 'created_at')
                    ->with([
                        'user' => function ($query) {
                            $query->select('id', 'first_name', 'last_name', 'email', 'department_id');
                            $query->without('roles');
                        },
                        'organization:id,name',
                    ]);

        /** for users under an organization */
        if ($organizationId = Request::header('X-Header-Organization')) {
            $query->whereHas('organization', function ($query) use ($organizationId) {
                $query->where('organization.id', $organizationId);
            });
        }

        $query->where('status', AccessRequestStatusEnum::Pending->value)
                ->whereHas('user');

        $query = SearchModelHelper::getResults($query, $parameters, false);

        return $this->applySortingAndPagination($query, $parameters);
    }

    private function applySortingAndPagination(Builder $query, array $parameters): LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);
        $sortBy = (string) ($parameters['sort_by'] ?? 'id');
        $sortDirection = (string) ($parameters['sort_order'] ?? 'asc');

        match ($sortBy) {
            'date' => $query->orderBy('created_at', $sortDirection),
            default => $query->orderBy($sortBy, $sortDirection),
        };

        return $query->paginate($perPage, ['*'], 'page', $currentPage);
    }

    public function getOrganizations(array $parameters): LengthAwarePaginator
    {
        $query = Organization::query()
                    ->select('id', 'name', 'slug');

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function handle(array $payload)
    {
        $payload['status'] = UserStatus::REQUESTED->value;

        $user = User::create($payload);
        $user->syncRoles(RolesEnum::User->value);

        $this->handleNewAccessRequest($user, $payload);

        SpatieLogger::log(
            model: $user->accessRequest,
            event: 'access-requests.submitted',
            log: 'new request access has been submitted'
        );

        return $user;
    }

    private function handleNewAccessRequest(User $user, array $payload): void
    {
        AccessRequest::create([
            'user_id' => $user->id,
            'organization_id' => $payload['organization_id'] ?? null,
            'message' => $payload['message'] ?? null,
        ]);

        $organization = array_key_exists('organization_id', $payload) 
            ? Organization::findOrFail($payload['organization_id'])
            : null;

        event(new AccessRequestSubmittedEvent($user, $organization));
    }

    public function decision(User $user, string $decision, array $payload)
    {
        $approve = UserStatus::APPROVED->value;
        $reject = UserStatus::REJECTED->value;

        if (!in_array($decision, AccessRequestDecisionEnum::values())) {
            throw new HttpException(Response::HTTP_BAD_REQUEST, __('exceptions.access-requests.invalid'));
        }

        if ($user->status !== UserStatus::REQUESTED->value) {
            throw new HttpException(Response::HTTP_CONFLICT, __('exceptions.access-requests.already-processed'));
        }

        // Map URL parameter to database value
        $statusValue = $decision === AccessRequestDecisionEnum::Approve->value ? $approve : $reject;

        $this->handleAccessRequestDecision($user, $statusValue, $payload);

        SpatieLogger::log(
            model: $user->accessRequest,
            event: "access-requests.{$statusValue}",
            log: "access request has been {$statusValue}",
            properties: $payload
        );

        return $user;
    }

    private function handleAccessRequestDecision(User $user, string $decision, array $payload): void
    {
        $user->update(['status' => $decision]);

        $user->accessRequest()->update([
            'status' => $decision,
            'reject_reason' => $payload['reject_reason'] ?? null,
            'approved_organization_id' => $payload['approved_organization_id'] ?? null,
        ]);

        $isRejected = $decision === UserStatus::REJECTED->value;
        if ($isRejected) {
            SendAccessRequestRejectedMailJob::dispatch($user->refresh(), $payload);
            return;
        }

        /** if approved, add the user to the approved organization and send account setup mail */
        SyncModelsHelper::toggle($user, 'organizations', [$payload['approved_organization_id']]);

        event(new ApprovedAccessRequestEvent($user));
    }
}
