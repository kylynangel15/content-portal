<?php

namespace Database\Factories;

use App\Features\Collections\Enums\CollectionStatusEnum;
use App\Features\Collections\Models\Collection;
use App\Features\Users\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Collections\Models\Collection>
 */
class CollectionFactory extends Factory
{
    protected $model = Collection::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->catchPhrase(),
            'description' => fake()->paragraphs(2, true),
            'status' => fake()->randomElement(CollectionStatusEnum::values()),
            'created_by' => User::inRandomOrder()->first()?->id,
        ];
    }

    /**
     * Configure the collection to be published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CollectionStatusEnum::PUBLISHED->value,
        ]);
    }

    /**
     * Configure the collection to be a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CollectionStatusEnum::DRAFT->value,
        ]);
    }

    /**
     * Configure the collection with a specific creator.
     */
    public function createdBy(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'created_by' => $user->id,
        ]);
    }
}
