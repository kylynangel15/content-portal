<?php

namespace Database\Factories;

use App\Features\Departments\Models\Department;
use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Users\Models\User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = UserStatus::values();

        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => fake()->randomElement([now(), null]),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'department_id' => Department::inRandomOrder()->first()?->id,
            'phone_number' => fake()->phoneNumber(),
            'company' => fake()->randomElement($this->getCompanies()),
            'position' => fake()->randomElement($this->getPositions()),
            'status' => fake()->randomElement($statuses),
            'affiliation' => fake()->randomElement($this->getAffiliations()),
            'download_permission' => fake()->boolean(80),
            'account_setup_token' => fake()->boolean(30) ? Str::random(32) : null,
            'account_setup_token_expires_at' => function (array $attributes) {
                return $attributes['account_setup_token'] ? now()->addDays(fake()->numberBetween(1, 7)) : null;
            },
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Configure the model to be an Intelsat Admin.
     */
    public function intelsatAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'company' => 'Intelsat',
            'download_permission' => true,
        ])->afterCreating(function (User $user) {
            $user->syncRoles(RolesEnum::IntelsatAdmin->value);
        });
    }

    /**
     * Configure the model to be an Organization Admin.
     */
    public function organizationAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'download_permission' => true,
        ])->afterCreating(function (User $user) {
            $user->syncRoles(RolesEnum::OrganizationAdmin->value);
        });
    }

    /**
     * Configure the model to be a regular user.
     */
    public function regularUser(): static
    {
        return $this->afterCreating(function (User $user) {
            $user->syncRoles(RolesEnum::User->value);
        });
    }

    private function getCompanies(): array
    {
        return [
            'Intelsat', 
            'SpaceX', 
            'NASA', 
            'Boeing', 
            'Lockheed Martin', 
            'Airbus', 
            'Thales Alenia Space'
        ];
    }

    private function getPositions(): array
    {
        return [
            'Software Engineer', 
            'Project Manager', 
            'Systems Analyst', 
            'Network Administrator', 
            'Data Scientist', 
            'Product Manager',
            'Technical Lead', 
            'Director', 
            'VP of Engineering', 
            'CTO'
        ];
    }

    private function getAffiliations(): array
    {
        return [
            'Partner', 
            'Client', 
            'Vendor', 
            'Employee', 
            'Contractor'
        ];
    }
}
