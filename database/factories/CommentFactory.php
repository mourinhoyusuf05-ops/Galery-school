<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'photo_id' => Photo::factory(),
            'author_name' => fake()->name(),
            'visitor_token' => (string) Str::uuid(),
            'body' => fake()->sentence(),
        ];
    }
}
