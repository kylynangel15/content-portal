<?php

namespace App\Features\Users\Services;

use App\Features\Users\Events\UserInvitedEvent;
use App\Features\Users\Models\User;
use App\Features\Users\Services\Interfaces\BulkImportServiceInterface;
use App\Features\Users\Services\Interfaces\UserServiceInterface;
use App\Helpers\SyncModelsHelper;
use App\Logger\SpatieLogger;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpKernel\Exception\HttpException;

class BulkImportService implements BulkImportServiceInterface
{
    public function __construct(
        private readonly UserServiceInterface $userService
    ) {
    }

    public function import(array $payload): void
    {
        $users = collect($payload['users']);

        $shouldUpdateExisting = (bool) ($payload['should_update_existing'] ?? false);
        $shouldSendInvitations = (bool) ($payload['should_send_invitations'] ?? false);
        $organizationId = (string) ($payload['organization_id'] ?? null);

        try {
            DB::beginTransaction();
            $this->processImporting($users, $shouldUpdateExisting, $shouldSendInvitations, $organizationId);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new HttpException(Response::HTTP_INTERNAL_SERVER_ERROR, __('exceptions.internal-server-error'));
        }

        DB::commit();

        SpatieLogger::log(
            null,
            'users.bulk-import',
            'a collection of users has been imported',
            $payload
        );
    }

    private function processImporting(
        Collection $users, 
        bool $shouldUpdateExisting, 
        bool $shouldSendInvitations, 
        string $organizationId
    ): void {
        $users->each(function ($user) use ($shouldUpdateExisting, $shouldSendInvitations, $organizationId) {
            $defaults = [
                'phone_number' => null,
                'department_id' => null,
                'company' => null,
                'affiliation' => null,
                'position' => null,
                'download_permission' => false,
            ];

            $data = array_merge($defaults, [
                'organization_id' => $organizationId,
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ], array_intersect_key($user, $defaults));

            $isNewUser = false;
            $user = User::where('email', $data['email'])->first();

            /**
             * NOTE: when shouldUpdateExisting is false and user already exists, we are ignoring them
             * https://app.clickup.com/t/86czgfahq
             */

            if (! $user) {
                $user = $this->userService->store($data);
                $isNewUser = true;
            }

            if (! $isNewUser && $user && $shouldUpdateExisting) {
                $user = $this->userService->update($data, $user);
            }

            if ($user && $organizationId) {
                SyncModelsHelper::toggle($user, 'organizations', [$organizationId], 'sync');
            }

            /** only send invitation if user is new */
            if ($isNewUser && $shouldSendInvitations) {
                event(new UserInvitedEvent($user));
            }
        });
    }
}
