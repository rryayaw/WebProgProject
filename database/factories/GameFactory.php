<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(fake()->numberBetween(1, 3), true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'developer' => fake()->company(),
            'publisher' => fake()->company(),
            'cover_image' => null,
            'release_year' => fake()->numberBetween(2000, (int) date('Y')),
        ];
    }
}
