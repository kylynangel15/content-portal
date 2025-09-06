<?php

namespace Database\Factories;

use App\Features\Watermarks\Models\Watermark;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Features\Watermarks\Models\Watermark>
 */
class WatermarkFactory extends Factory
{
    protected $model = Watermark::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['text', 'image']);

        return [
            'value' => $type === 'text' ? fake()->word() : null,
            'type' => $type,
            'image_path' => $type === 'image' ? 'watermarks/' . Str::uuid() . '.png' : null,
            'font_size' => $type === 'text' ? fake()->numberBetween(12, 96) : 72,
            'color' => $type === 'text' ? fake()->hexColor() : '#ff00004d',
            'opacity' => fake()->randomFloat(2, 0.1, 1),
            'rotate' => fake()->randomElement([-45, 0, 45, 90, -90, 180]),
        ];
    }

    /**
     * Configure the model factory to create a text watermark.
     */
    public function text(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'text',
                'value' => fake()->word(),
                'font_size' => fake()->numberBetween(12, 96),
                'color' => fake()->hexColor(),
            ];
        });
    }

    /**
     * Configure the model factory to create an image watermark.
     */
    public function image(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'image',
                'value' => null,
                'image_path' => 'watermarks/' . Str::uuid() . '.png',
            ];
        });
    }
    
    /**
     * Configure the model factory to create a diagonal watermark.
     */
    public function diagonal(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'rotate' => -45,
            ];
        });
    }
    
    /**
     * Configure the model factory to create a horizontal watermark.
     */
    public function horizontal(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'rotate' => 0,
            ];
        });
    }
    
    /**
     * Configure the model factory to create a watermark with high opacity.
     */
    public function highOpacity(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'opacity' => fake()->randomFloat(2, 0.7, 1.0),
            ];
        });
    }
    
    /**
     * Configure the model factory to create a watermark with low opacity.
     */
    public function lowOpacity(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'opacity' => fake()->randomFloat(2, 0.1, 0.4),
            ];
        });
    }
}
