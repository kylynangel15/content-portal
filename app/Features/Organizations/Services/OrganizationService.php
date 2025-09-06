<?php

namespace App\Features\Organizations\Services;

use App\Features\Organizations\Models\Organization;
use App\Features\Organizations\Services\Interfaces\OrganizationServiceInterface;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Mail\UserInvitationMail;
use App\Features\Users\Models\User;
use App\Helpers\SyncModelsHelper;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrganizationService implements OrganizationServiceInterface
{
    public function index(array $parameters)
    {
        $query = Organization::query()
                    ->select('id', 'name')
                    ->with('admins:id,first_name,last_name,email,department_id')
                    ->withCount(['admins', 'users']);

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function store(array $payload): Organization
    {
        $createAdminAccount = $payload['create_admin_account'] ?? false;
        $organization = Organization::create($payload);

        if ($createAdminAccount) {
            $payload = $this->createAndInviteNewAdmin($payload);
        }

        if (array_key_exists('admin_ids', $payload)) {
            $this->assignOrganizationAdmins($organization, $payload['admin_ids']);
        }

        $organization->load(['admins', 'users']);

        return $organization;
    }

    public function update(array $payload, Organization $organization): Organization
    {
        $createAdminAccount = $payload['create_admin_account'] ?? false;
        $organization->update($payload);

        if ($createAdminAccount) {
            $payload = $this->createAndInviteNewAdmin($payload);
        }

        if (array_key_exists('admin_ids', $payload)) {
            $this->assignOrganizationAdmins($organization, $payload['admin_ids']);
        }

        $organization->load(['admins', 'users']);

        return $organization->refresh();
    }

    private function createAndInviteNewAdmin(array $payload): array
    {
        $admin = User::create([
            'email' =>  $payload['email'],
            'first_name' =>  $payload['first_name'],
            'last_name' =>  $payload['last_name'],
        ]);

        Mail::to($admin)->queue(new UserInvitationMail($admin));

        $payload['admin_ids'] = [$admin->id];

        return $payload;
    }

    private function assignOrganizationAdmins(Organization $organization, array $adminIds, string $action = 'sync'): void
    {
        /** TODO: add organization_id on users table since users only belong to one organization */

        // SyncModelsHelper::toggle(
        //     $organization, 
        //     'users', 
        //     $adminIds, 
        //     $action, 
        //     ['is_admin' => true]
        // );

        // foreach ($adminIds as $key => $adminId) {
        //     $admin = User::find($adminId);

            /** I know, this is just a hack to make sure a user only has one organization in our current setup */
            // SyncModelsHelper::toggle(
            //     $admin,
            //     'organizations', 
            //     [$organization->id], 
            //     $action, 
            //     ['is_admin' => true]
            // );
        // }

        $syncData = array_combine(
            $adminIds,
            array_fill(0, count($adminIds), ['is_admin' => true])
        );

        /** add new organization admins */
        $organization->users()->syncWithoutDetaching($syncData);

        /** remove organization admins not on the */
        DB::table('organizations_users')
            ->where('organization_id', $organization->id)
            ->where('is_admin', true)
            ->whereNotIn('user_id', $adminIds)
            ->delete();

        /** make sure the user only has one role */
        foreach ($adminIds as $adminId) {
            $admin = User::find($adminId);
            $admin->syncRoles(RolesEnum::OrganizationAdmin->value);
        }
    }
}