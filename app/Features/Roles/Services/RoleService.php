<?php

namespace App\Features\Roles\Services;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Roles\Models\Role;
use App\Features\Roles\Services\Interfaces\PermissionServiceInterface;
use App\Features\Roles\Services\Interfaces\RoleServiceInterface;
use App\Features\Users\Mail\UserInvitationMail;
use App\Features\Users\Models\User;
use App\Helpers\SyncModelsHelper;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request;

class RoleService implements RoleServiceInterface
{
    public function __construct(
        private readonly PermissionServiceInterface $permissionService
    ) {
    }

    public function index(array $parameters)
    {
        $query = Role::query()
                    ->with(['users' => function ($query) {
                        $query->select('id', 'first_name', 'last_name', 'email', 'department_id', 'is_active', 'last_login_at');
                        $query->without('roles');
                    }])
                    ->select('id', 'public_name', 'name', 'created_at', 'updated_at');

        $query->whereIn('name', RolesEnum::all());

        if (! Auth::user()->isAnIntelsatAdmin()) {
            $query->whereNot('name', RolesEnum::IntelsatAdmin->value);
        }

        if ($organizationId = Request::header('X-Header-Organization')) {
            $query->orWhereHas('organizations', function ($query) use ($organizationId) {
                $query->where('organizations.id', $organizationId);
            });
        }

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function store(array $payload): Role
    {
        $createUserAccount = $payload['create_user_account'] ?? false;
        $organizationId = $payload['organization_id'] ?? null;

        /**
         * TODO:
         * assign the name input as the public_name and modify the name value to look like a slug to make it unique
         */
        $role = Role::create($payload);

        if (array_key_exists('organization_id', $payload)) {
            SyncModelsHelper::toggle($role, 'organizations', [$payload['organization_id']]);
        }

        if ($createUserAccount) {
            $payload = $this->createAndInviteNewUser($payload);
        }

        /** assign role to the users given */
        if (array_key_exists('user_ids', $payload)) {
            $this->syncRoleUsers($role, $payload['user_ids'], $organizationId);
        }

        $this->syncRolePermissions($role, $payload);

        if ($role->permissions->isEmpty()) {
            /** if permissions are not given, set the new role's permission the same as normal user */
            $normalUserRole = Role::where('name', RolesEnum::User->value)->first();
            $role->syncPermissions($normalUserRole->permissions);
        }

        $role->load([
            'users' => function ($query) {
                $query->select('id', 'first_name', 'last_name', 'email', 'department_id', 'is_active', 'last_login_at');
                $query->without('roles');
            }
        ]);

        return $role;
    }

    public function update(array $payload, Role $role): Role
    {
        $createUserAccount = $payload['create_user_account'] ?? false;
        $organizationId = $payload['organization_id'] ?? null;

        $role->update($payload);

        if (array_key_exists('organization_id', $payload)) {
            SyncModelsHelper::toggle($role, 'organizations', [$payload['organization_id']]);
        }

        if ($createUserAccount) {
            $payload = $this->createAndInviteNewUser($payload);
        }

        if (array_key_exists('user_ids', $payload)) {
            $this->syncRoleUsers($role, $payload['user_ids'], $organizationId);
        }

        $this->syncRolePermissions($role->refresh(), $payload);

        return $role->refresh();
    }

    private function createAndInviteNewUser(array $payload): array
    {
        $user = User::create([
            'email' =>  $payload['email'],
            'first_name' =>  $payload['first_name'],
            'last_name' =>  $payload['last_name'],
        ]);

        Mail::to($user)->queue(new UserInvitationMail($user));

        $payload['user_ids'] = [$user->id];

        return $payload;
    }

    private function syncRoleUsers(Role $role, array $userIds, ?string $organizationId = null): void
    {
        $users = User::whereIn('id', $userIds)->get();

        foreach ($users as $key => $user) {
            if ($organizationId) {
                /** assign the user to the organization */
                SyncModelsHelper::toggle($user, 'organizations', [$organizationId]);
            }

            /** make sure user only has one role */
            $user->syncRoles($role);
        }
    }

    private function syncRolePermissions(Role $role, array $payload): void
    {
        $role->refresh();

        if (array_key_exists('permissions', $payload)) {
            $this->permissionService->syncPermissions($role, $payload['permissions']);
        }
    }
}