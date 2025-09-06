<?php

namespace Database\Factories;

use App\Features\Favorites\Models\Favorite;
use App\Features\Publications\Models\Publication;
use App\Features\Users\Models\User;
use App\Features\Collections\Models\Collection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Favorites\Models\Favorite>
 */
class FavoriteFactory extends Factory
{
    protected $model = Favorite::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $favoriteableTypes = [
            Publication::class,
            Collection::class,
        ];

        $favoriteableType = fake()->randomElement($favoriteableTypes);
        $favoriteableId = null;

        if ($favoriteableType === Publication::class) {
            $favoriteableId = Publication::inRandomOrder()->first()?->id;
        } elseif ($favoriteableType === Collection::class) {
            $favoriteableId = Collection::inRandomOrder()->first()?->id;
        }

        return [
            'user_id' => User::inRandomOrder()->first()?->id,
            'favoritable_type' => $favoriteableType,
            'favoritable_id' => $favoriteableId,
        ];
    }

    /**
     * Configure the favorite to be for a publication.
     */
    public function forPublication(?Publication $publication = null): static
    {
        return $this->state(function (array $attributes) use ($publication) {
            return [
                'favoritable_type' => Publication::class,
                'favoritable_id' => $publication ? $publication->id : Publication::inRandomOrder()->first()?->id,
            ];
        });
    }

    /**
     * Configure the favorite to be for a collection.
     */
    public function forCollection(?Collection $collection = null): static
    {
        return $this->state(function (array $attributes) use ($collection) {
            return [
                'favoritable_type' => Collection::class,
                'favoritable_id' => $collection ? $collection->id : Collection::inRandomOrder()->first()?->id,
            ];
        });
    }

    /**
     * Configure the favorite to be for a specific user.
     */
    public function forUser(User $user): static
    {
        return $this->state(function (array $attributes) use ($user) {
            return [
                'user_id' => $user->id,
            ];
        });
    }
}
