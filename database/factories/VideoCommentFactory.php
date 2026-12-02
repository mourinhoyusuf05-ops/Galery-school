<?php

namespace Database\Factories;

use App\Models\Video;
use App\Models\VideoComment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<VideoComment>
 */
class VideoCommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'video_id' => Video::factory(),
            'author_name' => fake()->name(),
            'visitor_token' => (string) Str::uuid(),
            'body' => fake()->sentence(),
        ];
    }
}
