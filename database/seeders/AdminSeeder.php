<?php

namespace Database\Seeders;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    private const INTELSAT_ADMIN_EMAIL = 'admin@intelsat.com';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createIntelsatAdmin();
    }

    private function createIntelsatAdmin(): void
    {
        $intelsatAdmin = User::where('email', self::INTELSAT_ADMIN_EMAIL)->first();

        if (! $intelsatAdmin) {
            $intelsatAdmin = User::factory()->create([
                'first_name' => 'Admin',
                'last_name' => 'Intelsat',
                'email' => self::INTELSAT_ADMIN_EMAIL,
                'status' => UserStatus::ACCEPTED->value,
            ]);
        }

        $intelsatAdmin->syncRoles(RolesEnum::IntelsatAdmin->value);

        /**
         * previously the default admin account has `admin` role, but we changed it to `intelsat-admin` 
         */
        if ($intelsatAdmin->hasRole('admin')) {
            $intelsatAdmin->removeRole('admin');
        }

        if ($intelsatAdmin->hasRole('superadmin')) {
            $intelsatAdmin->removeRole('superadmin');
        }
    }
}
