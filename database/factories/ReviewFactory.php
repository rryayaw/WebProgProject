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
    /** Sentences for 8-10 scores. */
    private const POSITIVE = [
        'One of the best games I have played in years.',
        'The gameplay loop kept me hooked for hours.',
        'Gorgeous art direction and a fantastic soundtrack.',
        'Controls feel tight and responsive.',
        'The side quests are better written than most main stories.',
        'One of the best worlds I have explored in a game.',
        'Great value for the price, with plenty of content.',
        'The puzzles are clever without being frustrating.',
        'Co-op with friends is where it really shines.',
        'Every system clicks together by the second half.',
        'I finished it and immediately wanted to start again.',
        'Easy to recommend to anyone.',
    ];

    /** Sentences for 5-7 scores. */
    private const MIXED = [
        'The story starts slow but really pays off in the second half.',
        'Some difficulty spikes felt unfair, but beating them was satisfying.',
        'Combat gets repetitive after a while.',
        'Performance was rough in a few areas.',
        'I wish the ending had been a bit longer.',
        'Fun in short sessions, but it drags in long ones.',
        'Good ideas that are not always polished.',
        'Worth it on sale.',
        'The first ten hours are the strongest.',
        'Solid, but it never quite surprised me.',
    ];

    /** Sentences for 1-4 scores. */
    private const NEGATIVE = [
        'I dropped it after a few hours.',
        'The controls feel floaty and imprecise.',
        'Performance problems made it hard to enjoy.',
        'Too much grinding for too little reward.',
        'The story never gave me a reason to care.',
        'It looks nice, but there is not much underneath.',
        'Hard to recommend at full price.',
        'Menus and UI get in the way constantly.',
        'Not for me, even though I wanted to like it.',
    ];

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'rating' => fake()->numberBetween(4, 10),
            // Written to match the score, including one passed in by the caller.
            'body' => fn (array $attributes) => self::bodyFor((int) $attributes['rating']),
        ];
    }

    private static function bodyFor(int $rating): string
    {
        $sentences = match (true) {
            $rating >= 8 => self::POSITIVE,
            $rating >= 5 => self::MIXED,
            default => self::NEGATIVE,
        };

        return implode(' ', fake()->randomElements($sentences, fake()->numberBetween(2, 3)));
    }
}
