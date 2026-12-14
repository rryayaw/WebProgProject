<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_a_register_button_and_users_see_their_dashboard_link(): void
    {
        $this->get('/')->assertOk()->assertSee('Create an account')->assertDontSee('My dashboard');

        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('My dashboard')->assertDontSee('Create an account');
    }

    public function test_empty_states(): void
    {
        $this->get('/')
            ->assertSee('No games in the catalog yet.')
            ->assertSee('No reviews yet.');
    }

    public function test_trending_is_ordered_by_backlog_adds_in_the_last_30_days(): void
    {
        $popular = Game::factory()->create(['title' => 'Popular Game']);
        $medium = Game::factory()->create(['title' => 'Medium Game']);
        $oldHit = Game::factory()->create(['title' => 'Old Hit']);

        UserGame::factory()->count(3)->create(['game_id' => $popular->id]);
        UserGame::factory()->count(2)->create(['game_id' => $medium->id]);
        // Lots of adds, but all more than 30 days ago.
        UserGame::factory()->count(5)->create(['game_id' => $oldHit->id, 'created_at' => now()->subDays(45)]);

        $trending = $this->get('/')->viewData('trending');

        $this->assertSame(['Popular Game', 'Medium Game', 'Old Hit'], $trending->pluck('title')->all());
    }

    public function test_trending_shows_at_most_six_games(): void
    {
        Game::factory()->count(8)->create();

        $this->assertCount(6, $this->get('/')->viewData('trending'));
    }

    public function test_latest_reviews_newest_first_and_at_most_six(): void
    {
        Review::factory()->count(6)->create(['created_at' => now()->subDays(2)]);
        Review::factory()->create(['body' => 'The newest review of them all, fresh today.']);
        Review::factory()->create(['body' => 'An ancient review nobody should see here.', 'created_at' => now()->subYear()]);

        $response = $this->get('/');
        $reviews = $response->viewData('latestReviews');

        $this->assertCount(6, $reviews);
        $this->assertSame('The newest review of them all, fresh today.', $reviews->first()->body);
        $response->assertDontSee('An ancient review nobody should see here.');
    }
}
