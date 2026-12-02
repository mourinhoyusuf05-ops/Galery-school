<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'image_path' => 'images/gallery/classroom.jpg',
        ];
    }

    /**
     * Indicate that the photo has no location.
     */
    public function withoutLocation(): static
    {
        return $this->state(fn (array $attributes): array => [
            'location_id' => null,
        ]);
    }
}
