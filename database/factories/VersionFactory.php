<?php

namespace Database\Factories;

use App\Features\Publications\Models\Publication;
use App\Features\Versions\Enums\VersionTypeEnum;
use App\Features\Versions\Models\Version;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Versions\Models\Version>
 */
class VersionFactory extends Factory
{
    protected $model = Version::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $versionNo = fake()->numberBetween(1, 10);
        $createdAt = fake()->date();
        $releaseDate = fake()->optional(80)->dateTimeBetween($createdAt, '+3 months');

        return [
            'publication_id' => Publication::inRandomOrder()->first()?->id,
            'title' => 'Version ' . $versionNo . ' - ' . fake()->catchPhrase(),
            'description' => fake()->paragraph(),
            'version_no' => $versionNo,
            'type' => fake()->randomElement(VersionTypeEnum::values()),
            'version_meta' => json_encode([
                'revision' => fake()->optional(70)->randomElement(['A', 'B', 'C', 'D', 'E']),
                'applicable_config_no' => fake()->optional(60)->regexify('CFG-[A-Z]{3}-[0-9]{4}'),
                'file_size' => fake()->numberBetween(1, 50) . ' MB',
                'page_count' => fake()->numberBetween(10, 200),
                'author' => fake()->name(),
                'last_modified_by' => fake()->name(),
            ]),
            'issue_at' => fake()->optional(70)->dateTimeBetween('-1 year', 'now'),
            'release_date' => $releaseDate,
            'new_badge' => fake()->boolean(20),
            'is_current' => fake()->boolean(30),
        ];
    }

    /**
     * Configure the version to be a PDF type.
     */
    public function pdf(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => VersionTypeEnum::PDF->value,
        ]);
    }
    
    /**
     * Configure the version to be a Docs type.
     */
    public function docs(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => VersionTypeEnum::Docs->value,
        ]);
    }
    
    /**
     * Configure the version to be an XML type.
     */
    public function xml(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => VersionTypeEnum::XML->value,
        ]);
    }

    /**
     * Configure the version to be the current version.
     */
    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => true,
        ]);
    }
}
