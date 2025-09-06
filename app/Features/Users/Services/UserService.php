<?php

namespace App\Features\Users\Services;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Events\UserInvitedEvent;
use App\Features\Users\Services\Interfaces\UserServiceInterface;
use App\Http\Helpers\SearchModelHelper;
use App\Features\Users\Models\User;
use App\Helpers\SyncModelsHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Request;

class UserService implements UserServiceInterface
{
    public function getUsers(array $parameters)
    {
        $query = User::query()
            ->select('id', 'department_id', 'first_name', 'last_name', 'email', 'status', 'is_active', 'last_login_at')
            ->with(['organizations', 'roles']);

        $query = SearchModelHelper::getResults($query, $parameters, false);

        $organizationId = Request::header('X-Header-Organization') 
            ?? array_key_exists('organization_id', $parameters);

        /** for users under an organization */
        if ($organizationId) {
            $query->whereHas('organizations', function ($query) use ($organizationId) {
                $query->where('organizations.id', $organizationId);
            });
        }

        return $this->applySortingAndPagination($query, $parameters);
    }

    public function getAvailableUsers(array $parameters)
    {
        $organizationId = $parameters['organization_id'] ?? null;

        $query = User::query()
            ->select('id', 'department_id', 'first_name', 'last_name', 'email', 'is_active', 'last_login_at')
            ->with(['organizations']);

        $query = SearchModelHelper::getResults($query, $parameters, false);

        $query->whereDoesntHave('roles', function ($query) {
            $query->where('roles.name', RolesEnum::IntelsatAdmin->value);
        });

        if ($organizationId) {
            $query->where(function ($q) use ($organizationId) {
                $q->doesntHave('organizations')
                ->orWhere(function ($q2) use ($organizationId) {
                    $q2->whereHas('roles', function ($query) {
                        $query->where('roles.name', RolesEnum::OrganizationAdmin->value);
                    })->whereHas('organizations', function ($query) use ($organizationId) {
                        $query->where('organizations.id', $organizationId);
                    });
                });
            });
        } else {
            $query->doesntHave('organizations');
        }

        return $this->applySortingAndPagination($query, $parameters);
    }

    public function getOrganizationUsers(array $parameters)
    {
        $query = User::query()
            ->select('id', 'department_id', 'first_name', 'last_name', 'email', 'is_active', 'last_login_at')
            ->with(['organizations']);

        $query = SearchModelHelper::getResults($query, $parameters, false);

        $query->whereHas('roles', function ($query) {
            $query->where('roles.name', RolesEnum::User->value);
        });

        $organizationId = Request::header('X-Header-Organization') 
            ?? array_key_exists('organization_id', $parameters);

        /** for users under an organization */
        if ($organizationId) {
            $query->whereHas('organizations', function ($query) use ($organizationId) {
                $query->where('organizations.id', $organizationId)
                    ->where('organizations_users.is_admin', false);
            });
        }

        return $this->applySortingAndPagination($query, $parameters);
    }

    public function getOrganizationAdmins(array $parameters)
    {
        $query = User::query()
            ->select('id', 'department_id', 'first_name', 'last_name', 'email', 'is_active', 'last_login_at')
            ->with(['organizations']);

        $query = SearchModelHelper::getResults($query, $parameters, false);

        $query->whereHas('roles', function ($query) {
            $query->where('roles.name', RolesEnum::OrganizationAdmin->value);
        });

        $organizationId = Request::header('X-Header-Organization') 
            ?? array_key_exists('organization_id', $parameters);

        /** for admins under an organization */
        if ($organizationId) {
            $query->whereHas('organizations', function ($query) use ($organizationId) {
                $query->where('organizations.id', $organizationId)
                    ->where('organizations_users.is_admin', true);
            });
        }

        return $this->applySortingAndPagination($query, $parameters);
    }

    public function getIntelsatAdmins(array $parameters)
    {
        $query = User::query()
            ->select('id', 'department_id', 'first_name', 'last_name', 'email', 'is_active', 'last_login_at')
            ->with(['organizations']);

        $query = SearchModelHelper::getResults($query, $parameters, false);

        $query->whereHas('roles', function ($query) {
            $query->where('roles.name', RolesEnum::IntelsatAdmin->value);
        });

        return $this->applySortingAndPagination($query, $parameters);
    }

    private function applySortingAndPagination(Builder $query, array $parameters): LengthAwarePaginator
    {
        $perPage = (int) ($parameters['per_page'] ?? 15);
        $currentPage = (int) ($parameters['current_page'] ?? 1);

        $this->applySorting($query, $parameters);

        return $query->paginate($perPage, ['*'], 'page', $currentPage);
    }

    private function applySorting(Builder $query, array $parameters): void
    {
        $sortBy = (string) ($parameters['sort_by'] ?? 'id');
        $sortDirection = (string) ($parameters['sort_order'] ?? 'asc');

        match ($sortBy) {
            'department' => $this->sortByDepartment($query, $sortDirection),
            'role' => $this->sortByRole($query, $sortDirection),
            'status' => $query->orderByRaw("BINARY {$sortBy} {$sortDirection}"),
            default => $query->orderBy($sortBy, $sortDirection),
        };
    }

    private function sortByDepartment(Builder $query, string $direction): void
    {
        $query->leftJoin('departments', 'departments.id', '=', 'users.department_id')
            ->orderBy('departments.name', $direction)
            ->select('users.*');
    }

    private function sortByRole(Builder $query, string $direction): void
    {
        $query->leftJoin('model_has_roles', function ($join) {
                $join->on('users.id', '=', 'model_has_roles.model_id')
                    ->where('model_has_roles.model_type', '=', User::class);
            })
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->orderBy('roles.name', $direction)
            ->select('users.*');
    }

    public function store(array $payload): User
    {
        /** user role is default if it is not given */
        if (! array_key_exists('role', $payload)) {
            $payload['role'] = RolesEnum::User->value;
        }

        $user = User::create($payload);
        $user->syncRoles($payload['role']);

        $isAdmin = $payload['role'] === RolesEnum::OrganizationAdmin->value;

        if (array_key_exists('organization_id', $payload)) {
            SyncModelsHelper::toggle(
                $user, 
                'organizations', 
                [$payload['organization_id']], 
                'sync', 
                ['is_admin' => $isAdmin]
            );
        }

        event(new UserInvitedEvent($user));

        return $user;
    }

    public function update(array $payload, User $user): User
    {
        $user->update($payload);

        $isAdmin = false;

        /** make sure the user only has one role */
        if (array_key_exists('role', $payload)) {
            $user->syncRoles($payload['role']);

            $isAdmin = $payload['role'] === RolesEnum::OrganizationAdmin->value;
        }

        SyncModelsHelper::toggle(
            $user, 
            'organizations', 
            [$payload['organization_id']],
            'sync', 
            ['is_admin' => $isAdmin]
        );

        return $user->refresh();
    }
}
