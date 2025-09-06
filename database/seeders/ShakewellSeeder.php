<?php

namespace Database\Seeders;

use App\Features\Organizations\Models\Organization;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShakewellSeeder extends Seeder
{
    private const ORGANIZATION_NAME = 'Shakewell Agency';

    private const ORGANIZATION_ADMIN_EMAIL = 'admin@shakewell.com';

    private const ORGANIZATION_USER_EMAIL = 'user@shakewell.com';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createTestOrganization();
    }

    private function createTestOrganization(): void
    {
        $this->createOrganizationAdmin();

        $this->createOrganizationUser();
    }

    private function createOrganizationAdmin(): void
    {
        $organization = $this->createShakewellOrganization();

        $admin = User::where('email', self::ORGANIZATION_ADMIN_EMAIL)->first();

        if (! $admin) {
            $admin = User::factory()->create([
                'first_name' => 'Admin',
                'last_name' => 'Shakewell',
                'email' => self::ORGANIZATION_ADMIN_EMAIL,
                'status' => UserStatus::ACCEPTED->value,
            ]);
        }

        $admin->syncRoles(RolesEnum::OrganizationAdmin->value);

        $admin->organizations()->attach($organization, ['is_admin' => true]);
    }

    private function createOrganizationUser(): void
    {
        $organization = $this->createShakewellOrganization();

        $user = User::where('email', self::ORGANIZATION_USER_EMAIL)->first();

        if (! $user) {
            $user = User::factory()->create([
                'first_name' => 'User',
                'last_name' => 'Shakewell',
                'email' => self::ORGANIZATION_USER_EMAIL,
                'status' => UserStatus::ACCEPTED->value,
            ]);
        }

        $user->syncRoles(RolesEnum::User->value);

        $user->organizations()->attach($organization, ['is_admin' => false]);
    }

    private function createShakewellOrganization(): Organization
    {
        return Organization::firstOrCreate(['name' => self::ORGANIZATION_NAME]);
    }
}
