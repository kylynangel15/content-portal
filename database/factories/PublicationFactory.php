<?php

namespace Database\Factories;

use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Publications\Models\Publication>
 */
class PublicationFactory extends Factory
{
    protected $model = Publication::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(PublicationTypeEnum::values());

        return [
            'publication_no' => 'PUB-' . strtoupper(Str::random(8)) . '-' . fake()->numberBetween(1000, 9999),
            'title' => fake()->catchPhrase() . ' ' . fake()->words(3, true),
            'description' => fake()->paragraph(2),
            'type' => $type,
            'doc_type_id' => DocType::inRandomOrder()->first()?->id,
            'link' => $type === PublicationTypeEnum::ExternalLink->value ? fake()->url() : null,
            'new_badge' => fake()->boolean(20),
            'private' => fake()->boolean(30),
            'status' => fake()->randomElement(PublicationStatusEnum::values()),
            'custom_cover_photo_path' => fake()->boolean(40) ? 'covers/' . Str::uuid() . '.jpg' : null,
        ];
    }
    
    /**
     * Configure the model to be an Agile publication.
     */
    public function agile(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => PublicationTypeEnum::Agile->value,
            'link' => null,
        ]);
    }
    
    /**
     * Configure the model to be an External Link publication.
     */
    public function externalLink(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => PublicationTypeEnum::ExternalLink->value,
            'link' => fake()->url(),
        ]);
    }
    
    /**
     * Configure the model to be an Upload File publication.
     */
    public function uploadFile(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => PublicationTypeEnum::UploadFile->value,
            'link' => null,
        ]);
    }
    
    /**
     * Configure the model to be a published publication.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }
    
    /**
     * Configure the model to be a draft publication.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }
}
