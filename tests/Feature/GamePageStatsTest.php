<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The stats block near the top of a game page.
 */
class GamePageStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_score_rank_popularity_members_and_hours(): void
    {
        $best = Game::factory()->create(['title' => 'Best Game']);
        Review::factory()->create(['game_id' => $best->id, 'rating' => 10]);
        Review::factory()->create(['game_id' => $best->id, 'rating' => 10]);

        $game = Game::factory()->create(['title' => 'Our Game']);
        Review::factory()->create(['game_id' => $game->id, 'rating' => 8]);
        Review::factory()->create(['game_id' => $game->id, 'rating' => 7]);
        UserGame::factory()->status('finished')->create(['game_id' => $game->id, 'hours_played' => 30]);
        UserGame::factory()->status('playing')->create(['game_id' => $game->id, 'hours_played' => 11]);
        UserGame::factory()->status('wishlist')->create(['game_id' => $game->id]);

        $response = $this->get("/games/{$game->slug}")->assertOk();

        $response->assertViewHas('scoreRank', 2)
            ->assertViewHas('popularityRank', 1)
            ->assertSee('7.5/10')
            ->assertSee('#2')
            ->assertSee('#1')
            ->assertSee(route('top').'#rank-2', false)
            ->assertSee(route('top', ['by' => 'popularity']).'#rank-1', false)
            ->assertSee('from 2 players')
            ->assertSeeInOrder(['Wishlist', '1', 'Playing', '1', 'Finished', '1', 'Dropped', '0']);

        $this->assertSame(3, $response->viewData('members')['members']);
        $this->assertSame(20.5, $response->viewData('members')['avg_hours']);
    }

    public function test_a_game_with_too_few_reviews_is_not_ranked(): void
    {
        $game = Game::factory()->create();
        Review::factory()->create(['game_id' => $game->id, 'rating' => 10]);

        $this->get("/games/{$game->slug}")
            ->assertViewHas('scoreRank', null)
            ->assertSee('Needs 2 reviews')
            ->assertSee('No hours logged');
    }

    public function test_rank_links_point_at_the_right_page_of_the_ranking(): void
    {
        Game::factory()->count(30)->create();
        $last = Game::rankedByPopularity()->get()->last();

        $this->get("/games/{$last->slug}")
            ->assertViewHas('popularityRank', 30)
            ->assertSee(route('top', ['by' => 'popularity', 'page' => 2]).'#rank-30');
    }

    public function test_genres_and_platforms_link_to_the_filtered_catalog(): void
    {
        $game = Game::factory()->create();
        $genre = Genre::factory()->create(['name' => 'Metroidvania']);
        $platform = Platform::factory()->create(['name' => 'Steam Deck']);
        $game->genres()->attach($genre);
        $game->platforms()->attach($platform);

        $this->get("/games/{$game->slug}")
            ->assertSee('href="'.route('games.index', ['genre' => $genre->id]).'">Metroidvania', false)
            ->assertSee('href="'.route('games.index', ['platform' => $platform->id]).'">Steam Deck', false);
    }

    public function test_reviews_are_listed_newest_first(): void
    {
        $game = Game::factory()->create();
        Review::factory()->create(['game_id' => $game->id, 'body' => 'Written last week.', 'created_at' => now()->subWeek()]);
        Review::factory()->create(['game_id' => $game->id, 'body' => 'Written yesterday.', 'created_at' => now()->subDay()]);

        $this->get("/games/{$game->slug}")->assertSeeInOrder(['Written yesterday.', 'Written last week.']);
    }
}
