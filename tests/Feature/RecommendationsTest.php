<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * "You might also like" on a game page: games that share a genre,
 * the closest match first, then the best rated.
 */
class RecommendationsTest extends TestCase
{
    use RefreshDatabase;

    private function game(string $title, array $genres, array $ratings = []): Game
    {
        $game = Game::factory()->create(['title' => $title]);
        $game->genres()->attach(collect($genres)->pluck('id'));

        foreach ($ratings as $rating) {
            Review::factory()->create(['game_id' => $game->id, 'rating' => $rating]);
        }

        return $game;
    }

    public function test_games_sharing_a_genre_best_rated_first(): void
    {
        $rpg = Genre::factory()->create(['name' => 'RPG']);
        $puzzle = Genre::factory()->create(['name' => 'Puzzle']);

        $game = $this->game('Our Game', [$rpg]);
        $this->game('Good RPG', [$rpg], [7]);
        $this->game('Great RPG', [$rpg], [9, 10]);
        $this->game('Unrated RPG', [$rpg]);
        $this->game('Great Puzzle', [$puzzle], [10]);

        $this->assertSame(['Great RPG', 'Good RPG', 'Unrated RPG'], $game->recommendations()->pluck('title')->all());

        $this->get("/games/{$game->slug}")
            ->assertSeeText('You might also like')
            ->assertSeeInOrder(['Great RPG', 'Good RPG', 'Unrated RPG'])
            ->assertDontSeeText('Great Puzzle');
    }

    public function test_more_shared_genres_beat_a_higher_score(): void
    {
        $action = Genre::factory()->create();
        $rpg = Genre::factory()->create();

        $game = $this->game('Our Game', [$action, $rpg]);
        $this->game('Partial Match', [$action], [10]);
        $this->game('Close Match', [$action, $rpg], [6]);

        $this->assertSame(['Close Match', 'Partial Match'], $game->recommendations()->pluck('title')->all());
    }

    public function test_no_section_without_similar_games(): void
    {
        $game = $this->game('Lonely Game', [Genre::factory()->create()]);
        $this->game('Other Game', [Genre::factory()->create()]);

        $this->get("/games/{$game->slug}")
            ->assertOk()
            ->assertDontSeeText('You might also like');
    }

    public function test_the_list_is_capped(): void
    {
        $genre = Genre::factory()->create();
        $game = $this->game('Our Game', [$genre]);
        foreach (range(1, 15) as $i) {
            $this->game("Game {$i}", [$genre]);
        }

        $this->assertCount(12, $game->recommendations());
    }
}
