<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'post_id' => Post::factory(),
            'user_id' => fake()->boolean(80) ? User::factory() : null,
            'author_name' => fn (array $attributes) => $attributes['user_id'] ? null : fake()->name(),
            'author_email' => fn (array $attributes) => $attributes['user_id'] ? null : fake()->safeEmail(),
            'body' => fake()->paragraph(),
            'approved' => fake()->boolean(80),
        ];
    }
}
