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

    public function test_guests_see_a_register_button_and_users_see_their_backlog_link(): void
    {
        $this->get('/')->assertOk()->assertSee('Create an account')->assertDontSee('My backlog');

        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('My backlog')->assertDontSee('Create an account');
    }

    public function test_there_is_no_stats_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/')->assertDontSee('/dashboard', false);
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

    public function test_latest_reviews_newest_first_and_at_most_twelve(): void
    {
        Review::factory()->count(12)->create(['created_at' => now()->subDays(2)]);
        Review::factory()->create(['body' => 'The newest review of them all, fresh today.']);
        Review::factory()->create(['body' => 'An ancient review nobody should see here.', 'created_at' => now()->subYear()]);

        $response = $this->get('/');
        $reviews = $response->viewData('latestReviews');

        $this->assertCount(12, $reviews);
        $this->assertSame('The newest review of them all, fresh today.', $reviews->first()->body);
        $response->assertDontSee('An ancient review nobody should see here.');
    }

    public function test_new_releases_by_release_year_then_newest_added(): void
    {
        Game::factory()->create(['title' => 'Old Release', 'release_year' => 2001]);
        Game::factory()->create(['title' => 'Added Earlier', 'release_year' => 2024, 'created_at' => now()->subDays(5)]);
        Game::factory()->create(['title' => 'Added Later', 'release_year' => 2024, 'created_at' => now()->subDay()]);

        $this->assertSame(
            ['Added Later', 'Added Earlier', 'Old Release'],
            $this->get('/')->viewData('newReleases')->pluck('title')->all(),
        );
    }

    public function test_recently_added_leaves_out_games_already_in_new_releases(): void
    {
        Game::factory()->count(6)->create(['release_year' => 2024]);
        $old = Game::factory()->create(['title' => 'Old But Just Added', 'release_year' => 1998, 'created_at' => now()->addMinute()]);

        $response = $this->get('/');

        $this->assertNotContains($old->id, $response->viewData('newReleases')->modelKeys());
        $this->assertSame('Old But Just Added', $response->viewData('recentlyAdded')->first()->title);
        $this->assertEmpty(array_intersect(
            $response->viewData('newReleases')->modelKeys(),
            $response->viewData('recentlyAdded')->modelKeys(),
        ));
    }

    public function test_top_rated_is_ranked_and_needs_two_reviews(): void
    {
        $lone = Game::factory()->create(['title' => 'Lone Perfect Ten']);
        Review::factory()->create(['game_id' => $lone->id, 'rating' => 10]);

        $good = Game::factory()->create(['title' => 'Good Game']);
        Review::factory()->count(2)->create(['game_id' => $good->id, 'rating' => 8]);

        $great = Game::factory()->create(['title' => 'Great Game']);
        Review::factory()->count(2)->create(['game_id' => $great->id, 'rating' => 9]);

        $response = $this->get('/');

        $this->assertSame(['Great Game', 'Good Game'], $response->viewData('topRated')->pluck('title')->all());
        $response->assertSee(route('top'), false);
    }

    public function test_top_rated_explains_the_rule_when_nothing_qualifies(): void
    {
        Game::factory()->create();

        $this->get('/')->assertSee('A game needs 2 reviews to be ranked.');
    }

    public function test_most_tracked_counts_members_of_any_status(): void
    {
        $tracked = Game::factory()->create(['title' => 'Tracked A Lot']);
        UserGame::factory()->status('wishlist')->create(['game_id' => $tracked->id]);
        UserGame::factory()->status('dropped')->create(['game_id' => $tracked->id]);
        UserGame::factory()->status('playing')->create(['game_id' => Game::factory()->create(['title' => 'Tracked Once'])->id]);

        $mostTracked = $this->get('/')->viewData('mostTracked');

        $this->assertSame(['Tracked A Lot', 'Tracked Once'], $mostTracked->pluck('title')->take(2)->all());
        $this->assertSame(2, $mostTracked->first()->members_count);
    }

    public function test_guests_get_one_compact_line_not_a_landing_page(): void
    {
        $this->get('/')
            ->assertSee('Log in to keep a backlog and review games.')
            ->assertSee('id="home-search"', false)
            ->assertDontSee('gt-home-hero', false)
            ->assertDontSee('How it works');
    }

    public function test_logged_in_users_get_their_backlog_counts_with_links(): void
    {
        $user = User::factory()->create();
        UserGame::factory()->status('finished')->count(2)->create(['user_id' => $user->id]);
        UserGame::factory()->status('wishlist')->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/');

        $this->assertSame(['wishlist' => 1, 'playing' => 0, 'finished' => 2, 'dropped' => 0], $response->viewData('myCounts')->all());
        $response->assertSee(route('backlog.index', ['status' => 'finished']), false)
            ->assertSee("You're not playing anything right now.", false)
            ->assertDontSee('Log in to keep a backlog');
    }

    public function test_the_home_page_query_count_does_not_grow_with_content(): void
    {
        Review::factory()->count(3)->create();

        \DB::enableQueryLog();
        $this->get('/')->assertOk();
        $fewer = count(\DB::getQueryLog());

        Review::factory()->count(12)->create();
        UserGame::factory()->count(10)->create();

        \DB::flushQueryLog();
        $this->get('/')->assertOk();

        $this->assertSame($fewer, count(\DB::getQueryLog()));
    }
}
