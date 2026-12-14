<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Database\Seeder;

/**
 * Seeds the admin and 5 demo users, each with a random backlog and reviews.
 * Every account's password is "password".
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@demo.test',
        ]);

        $games = Game::all();

        foreach (range(1, 5) as $i) {
            $user = User::factory()->create([
                'email' => "user{$i}@demo.test",
            ]);

            foreach ($games->random(fake()->numberBetween(8, 15)) as $game) {
                $status = fake()->randomElement(UserGame::STATUSES);

                UserGame::factory()->status($status)->create([
                    'user_id' => $user->id,
                    'game_id' => $game->id,
                ]);

                // Most people review what they finished or dropped,
                // and some review what they're still playing.
                $reviewChance = match ($status) {
                    'finished' => 80,
                    'dropped' => 60,
                    'playing' => 30,
                    'wishlist' => 0,
                };

                if (fake()->boolean($reviewChance)) {
                    Review::factory()->create([
                        'user_id' => $user->id,
                        'game_id' => $game->id,
                        'rating' => $status === 'dropped'
                            ? fake()->numberBetween(2, 6)
                            : fake()->numberBetween(6, 10),
                    ]);
                }
            }
        }
    }
}
