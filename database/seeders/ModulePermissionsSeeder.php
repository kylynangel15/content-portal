<?php

namespace Database\Seeders;

use App\Features\Roles\Enums\ModulesEnum;
use App\Features\Roles\Enums\PermissionsEnum;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Roles\Models\Permission;
use App\Features\Roles\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\PermissionRegistrar;

class ModulePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->resetCachedPermissions();
        $this->syncPermissions();
        $this->assignPermissionsToRoles();
        $this->resetPermissionCache();
    }

    /**
     * Clear the cached permissions.
     */
    private function resetCachedPermissions(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Sync permissions with PermissionsEnum.
     */
    private function syncPermissions(): void
    {
        $validPermissions = PermissionsEnum::all();

        Permission::whereNotIn('name', $validPermissions)->delete();

        foreach ($validPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }
    }

    /**
     * Assign permissions to roles.
     */
    private function assignPermissionsToRoles(): void
    {
        $roleNames = [
            RolesEnum::IntelsatAdmin->value,
            RolesEnum::OrganizationAdmin->value,
            RolesEnum::User->value,
        ];

        $roles = [];

        // Create or fetch roles and clear their permissions
        foreach ($roleNames as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName], ['guard_name' => 'web']);
            $role->permissions()->detach();
            $roles[$roleName] = $role;
        }

        $roles[RolesEnum::IntelsatAdmin->value]
            ->givePermissionTo(Permission::all());

        $roles[RolesEnum::OrganizationAdmin->value]
            ->givePermissionTo($this->organizationAdminPermissions());

        $roles[RolesEnum::User->value]
            ->givePermissionTo($this->userPermissions());
    }

    /**
     * Create or fetch roles by name.
     */
    private function ensureRolesExist(array $roleNames): array
    {
        return collect($roleNames)
            ->mapWithKeys(fn($name) => [
                $name => Role::firstOrCreate(['name' => $name], ['guard_name' => 'web'])
            ])
            ->toArray();
    }

    /**
     * Permissions assigned to organization admins.
     */
    private function organizationAdminPermissions(): array
    {
        return array_map(fn($e) => $e->value, [
            // Home module
            PermissionsEnum::HomeView,

            // Search module
            PermissionsEnum::SearchView,
            PermissionsEnum::SearchPerform,

            // Favorites module
            PermissionsEnum::FavoritesView,
            PermissionsEnum::FavoritesAdd,
            PermissionsEnum::FavoritesRemove,

            // Collections module
            PermissionsEnum::CollectionsView,

            // Document Viewer module
            PermissionsEnum::DocumentViewerView,
            PermissionsEnum::DocumentViewerSearch,
            PermissionsEnum::DocumentViewerShare,
            PermissionsEnum::DocumentViewerDownload,

            // Settings module
            PermissionsEnum::SettingsView,

            // Collections organization roles permissions (Organization Admins only)
            PermissionsEnum::SettingsCollectionsAssignToOrganizationRoles,
            PermissionsEnum::SettingsCollectionsRemoveFromOrganizationRole,

            // Roles module
            PermissionsEnum::SettingsRolesView,
            PermissionsEnum::SettingsRolesCreate,
            PermissionsEnum::SettingsRolesEdit,
            PermissionsEnum::SettingsRolesDelete,

            // Users module
            PermissionsEnum::SettingsUsersView,
            PermissionsEnum::SettingsUsersCreate,
            PermissionsEnum::SettingsUsersEdit,
            PermissionsEnum::SettingsUsersDelete,
            PermissionsEnum::SettingsUsersBulkImport,
        ]);
    }

    /**
     * Permissions assigned to regular users.
     */
    private function userPermissions(): array
    {
        return array_map(fn($e) => $e->value, [
            // Home module
            PermissionsEnum::HomeView,

            // Search module
            PermissionsEnum::SearchView,
            PermissionsEnum::SearchPerform,

            // Favorites module
            PermissionsEnum::FavoritesView,
            PermissionsEnum::FavoritesAdd,
            PermissionsEnum::FavoritesRemove,

            // Collections module
            PermissionsEnum::CollectionsView,

            // Document Viewer module
            PermissionsEnum::DocumentViewerView,
            PermissionsEnum::DocumentViewerSearch,
            PermissionsEnum::DocumentViewerShare,
            PermissionsEnum::DocumentViewerDownload,
        ]);
    }

    /**
     * Reset permission cache via Artisan.
     */
    private function resetPermissionCache(): void
    {
        Artisan::call("permission:cache-reset");
    }
}
