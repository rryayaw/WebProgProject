<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserGame>
 */
class UserGameFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            ...$this->fieldsFor(fake()->randomElement(UserGame::STATUSES)),
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => $this->fieldsFor($status));
    }

    /**
     * Hours and finish date that make sense for the given status.
     */
    private function fieldsFor(string $status): array
    {
        return [
            'status' => $status,
            'hours_played' => match ($status) {
                'wishlist' => 0,
                'playing' => fake()->numberBetween(1, 60),
                'finished' => fake()->numberBetween(8, 150),
                'dropped' => fake()->numberBetween(1, 15),
            },
            'finished_at' => $status === 'finished'
                ? fake()->dateTimeBetween('-12 months', 'now')->format('Y-m-d')
                : null,
        ];
    }
}
