<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $word = fake()->word();
        $suffix = Str::random(5);

        return [
            'name' => ucfirst($word) . ' ' . $suffix,
            'slug' => Str::slug($word . '-' . $suffix),
            'description' => fake()->sentence(),
        ];
    }
}
