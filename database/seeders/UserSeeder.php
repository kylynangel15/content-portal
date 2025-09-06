<?php

namespace Database\Seeders;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory()->count(5)->create();
        $users->each->syncRoles(RolesEnum::User->value);
    }
}
