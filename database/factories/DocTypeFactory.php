<?php

namespace Database\Factories;

use App\Features\DocTypes\Models\DocType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\DocTypes\Models\DocType>
 */
class DocTypeFactory extends Factory
{
    protected $model = DocType::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $docTypes = [
            'Technical Specification',
            'User Manual',
            'White Paper',
            'Case Study',
            'Research Report',
            'Product Brochure',
            'Installation Guide',
            'API Documentation',
            'Release Notes',
            'Security Guidelines',
            'Compliance Document',
            'Training Material',
            'Reference Architecture',
            'Implementation Guide',
            'Best Practices',
            'Troubleshooting Guide',
            'System Requirements',
            'Deployment Guide',
            'Configuration Manual',
            'Quick Start Guide'
        ];

        return [
            'title' => fake()->unique()->randomElement($docTypes),
        ];
    }
}
