<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    private const SENTENCES = [
        'The gameplay loop kept me hooked for hours.',
        'Gorgeous art direction and a fantastic soundtrack.',
        'The story starts slow but really pays off in the second half.',
        'Controls feel tight and responsive.',
        'Some difficulty spikes felt unfair, but beating them was satisfying.',
        'Great value for the price, with plenty of content.',
        'Performance was rough in a few areas.',
        'The side quests are better written than most main stories.',
        'Combat gets repetitive after a while.',
        'One of the best worlds I have explored in a game.',
        'I wish the ending had been a bit longer.',
        'Perfect game to play in short sessions.',
        'Co-op with friends is where it really shines.',
        'The puzzles are clever without being frustrating.',
    ];

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'rating' => fake()->numberBetween(4, 10),
            'body' => implode(' ', fake()->randomElements(self::SENTENCES, fake()->numberBetween(2, 4))),
        ];
    }
}
