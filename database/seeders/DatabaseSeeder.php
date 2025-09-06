<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ModulePermissionsSeeder::class,
            DocTypeSeeder::class,
            AdminSeeder::class,
            ShakewellSeeder::class,
            WatermarkSeeder::class,
        ]);

        /** fake data for local development */
        if (config('app.env') !== 'production') {
            $this->call([
                DepartmentSeeder::class,
                CollectionSeeder::class,
                UserSeeder::class,
                OrganizationSeeder::class,
                // PublicationSeeder::class,
                // VersionSeeder::class,
            ]);
        }
    }
}
