<?php

namespace App\Console\Commands;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Roles\Models\Role;
use Illuminate\Console\Command;

class PopulateDefaultRolesPublicNameCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'default-roles:populate-public-name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /** Populate default roles */
        $rolesToUpdate = [
            RolesEnum::IntelsatAdmin->value => 'Intelsat Admin',
            RolesEnum::OrganizationAdmin->value => 'Airline Admin',
            RolesEnum::User->value => 'Airline User',
        ];

        foreach ($rolesToUpdate as $roleName => $publicName) {
            $role = Role::where('name', $roleName)->first();

            if ($role) {
                $role->update(['public_name' => $publicName]);
            }
        }
    }
}
