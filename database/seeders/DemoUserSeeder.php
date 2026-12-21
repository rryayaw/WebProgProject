<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Database\Seeder;

// Admin + 10 demo users with reviews and backlogs; password is "password".
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@demo.test',
        ]);

        $users = collect(range(1, 10))->map(fn ($i) => User::factory()->create([
            'email' => "user{$i}@demo.test",
        ]));

        foreach (Game::all() as $game) {
            // How good the game is overall; its reviews land around this.
            $quality = fake()->numberBetween(5, 9);

            foreach ($users->random(fake()->numberBetween(2, 5)) as $user) {
                $rating = $quality + fake()->randomElement([-2, -1, -1, 0, 0, 0, 1, 1, 2]);
                $this->review($user, $game, max(1, min(10, $rating)));
            }
        }

        foreach ($users as $user) {
            $games = Game::whereNotIn('id', $user->userGames()->select('game_id'))
                ->inRandomOrder()
                ->take(fake()->numberBetween(4, 8))
                ->get();

            foreach ($games as $game) {
                $this->track($user, $game, fake()->randomElement(['wishlist', 'wishlist', 'playing']));
            }
        }
    }

    // Low scores dropped the game; others finished or are playing.
    private function review(User $user, Game $game, int $rating): void
    {
        $status = $rating <= 4 ? 'dropped' : (fake()->boolean(80) ? 'finished' : 'playing');
        $entry = $this->track($user, $game, $status);
        $reviewedAt = fake()->dateTimeBetween($entry->created_at, 'now');

        Review::factory()->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'rating' => $rating,
            'created_at' => $reviewedAt,
            'updated_at' => $reviewedAt,
        ]);
    }

    // Spread over the last four months so trending has real dates.
    private function track(User $user, Game $game, string $status): UserGame
    {
        $addedAt = fake()->dateTimeBetween('-120 days', '-1 day');

        return UserGame::factory()->status($status)->create([
            'user_id' => $user->id,
            'game_id' => $game->id,
            'finished_at' => $status === 'finished' ? fake()->dateTimeBetween($addedAt, 'now')->format('Y-m-d') : null,
            'created_at' => $addedAt,
            'updated_at' => $addedAt,
        ]);
    }
}
