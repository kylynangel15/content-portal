<?php

namespace App\Features\Roles\Services;

use App\Features\Roles\Models\Role;
use App\Features\Roles\Services\Interfaces\RoleUserServiceInterface;
use App\Features\Users\Models\User;
use App\Http\Helpers\SearchModelHelper;

class RoleUserService implements RoleUserServiceInterface
{
    public function index(Role $role, array $parameters)
    {
        $query = User::whereRelation('roles', 'role_id', $role->id);

        return SearchModelHelper::getResults($query, $parameters);
    }

    public function syncRoleForUsers(Role $role, array $payload): Role
    {
        $userIds = $payload['user_ids'];

        $currentUserIds = User::role($role)->get()->pluck('id')->toArray();
        $removeUserIds = array_diff($currentUserIds, $userIds);

        $removeUsers = User::whereIn('id', $removeUserIds)->get();
        $assignUsers = User::whereIn('id', $userIds)->get();

        foreach ($removeUsers as $removeUser) {
            $removeUser->removeRole($role->name);
        }

        foreach ($assignUsers as $assignUser) {
            $assignUser->syncRoles($role);
        }

        return $role;
    }
}