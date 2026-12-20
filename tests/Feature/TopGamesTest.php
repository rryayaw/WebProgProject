<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopGamesTest extends TestCase
{
    use RefreshDatabase;

    private function rated(string $title, array $ratings): Game
    {
        $game = Game::factory()->create(['title' => $title]);
        foreach ($ratings as $rating) {
            Review::factory()->create(['game_id' => $game->id, 'rating' => $rating]);
        }

        return $game;
    }

    public function test_guests_can_open_the_ranking(): void
    {
        $this->get('/top')->assertOk()->assertSee('Top games')->assertSee('No ranked games yet.');
    }

    public function test_by_score_ranks_games_with_enough_reviews_and_numbers_them(): void
    {
        $this->rated('Second Place', [8, 8]);
        $this->rated('First Place', [10, 9]);
        $this->rated('Lone Ten', [10]);

        $response = $this->get('/top');

        $this->assertSame(['First Place', 'Second Place'], $response->viewData('games')->pluck('title')->all());
        $response->assertSeeInOrder(['id="rank-1"', 'First Place', '9.5', 'id="rank-2"', 'Second Place', '8.0'], false)
            ->assertDontSee('Lone Ten')
            ->assertViewHas('unranked', 1)
            ->assertSee("game has fewer and isn't ranked yet.");
    }

    public function test_by_popularity_ranks_every_game_by_members(): void
    {
        $quiet = Game::factory()->create(['title' => 'Quiet One']);
        $busy = Game::factory()->create(['title' => 'Busy One']);
        UserGame::factory()->count(3)->create(['game_id' => $busy->id]);
        UserGame::factory()->create(['game_id' => $quiet->id]);
        Game::factory()->create(['title' => 'Nobody Tracks This']);

        $response = $this->get('/top?by=popularity');

        $this->assertSame(['Busy One', 'Quiet One', 'Nobody Tracks This'], $response->viewData('games')->pluck('title')->all());
        $this->assertSame(3, $response->viewData('games')->first()->members_count);
        $response->assertSeeInOrder(['Score', 'Reviews', 'aria-sort="descending"', 'Members</th>'], false);
    }

    public function test_unknown_ranking_falls_back_to_score(): void
    {
        $this->get('/top?by=nonsense')->assertOk()->assertViewHas('by', 'score');
        $this->get('/top?by[]=x')->assertOk()->assertViewHas('by', 'score');
    }

    public function test_twenty_five_per_page_and_ranks_continue_on_the_next_page(): void
    {
        Game::factory()->count(26)->create();

        $first = $this->get('/top?by=popularity');
        $this->assertCount(25, $first->viewData('games')->items());
        $first->assertSee('by=popularity&amp;page=2', false);

        $this->get('/top?by=popularity&page=2')->assertSee('id="rank-26"', false);
    }

    public function test_main_navigation_links_to_top_and_reviews(): void
    {
        $this->get('/games')
            ->assertSee('href="'.route('top').'"', false)
            ->assertSee('href="'.route('reviews.index').'"', false);
    }
}
