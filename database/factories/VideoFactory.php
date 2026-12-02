<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_id' => null,
            'location_id' => null,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'video_path' => 'videos/school-highlights.mp4',
        ];
    }
}
