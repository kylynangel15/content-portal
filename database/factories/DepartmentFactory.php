<?php

namespace Database\Factories;

use App\Features\Departments\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Departments\Models\Department>
 */
class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments = [
            'Engineering',
            'Marketing',
            'Sales',
            'Human Resources',
            'Finance',
            'Research and Development',
            'Customer Support',
            'Operations',
            'Information Technology',
            'Product Management',
            'Legal',
            'Quality Assurance',
            'Business Development',
            'Public Relations',
            'Administration',
            'Supply Chain',
            'Design',
            'Data Science',
            'Security',
            'Content Strategy'
        ];

        return [
            'name' => fake()->unique()->randomElement($departments),
        ];
    }
}
