<?php

namespace Tests;

use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->make(PermissionRegistrar::class)->forgetCachedPermissions();

        Artisan::call('db:seed', ['--class' => 'Database\Seeders\ModulePermissionsSeeder']);
    }

    public function actingAsSanctumUser(?User $user = null)
    {
        $user = $user ?? User::factory()->create();
        Sanctum::actingAs($user);

        return $user;
    }

    public function actingAsAdminUser()
    {
        $user = $this->actingAsSanctumUser();
        $user->syncRoles('admin');

        return $user;
    }

    public function actingAsSuperadminUser()
    {
        $user = $this->actingAsSanctumUser();
        $user->syncRoles('superadmin');

        return $user;
    }

    public function actingAsIntelsatAdmin()
    {
        $user = $this->actingAsSanctumUser();
        $user->syncRoles(RolesEnum::IntelsatAdmin->value);

        return $user;
    }

    public function actingAsOrganizationAdmin(Organization $organization)
    {
        $user = $this->actingAsSanctumUser();
        $user->syncRoles(RolesEnum::OrganizationAdmin->value);

        $user->organizations()->create([
            'organization_id' => $organization->id,
            'is_admin' => true,
        ]);

        return $user;
    }
}
