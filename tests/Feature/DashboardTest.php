<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->user = User::factory()->create();
        $this->travelTo('2026-12-14 12:00:00');
    }

    private function entry(string $status, array $attributes = []): UserGame
    {
        return UserGame::factory()->status($status)->create(['user_id' => $this->user->id, ...$attributes]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_empty_state_when_backlog_is_empty(): void
    {
        $this->actingAs($this->user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Your dashboard fills up once you add games')
            ->assertDontSee('status-chart');
    }

    public function test_tiles(): void
    {
        $this->entry('playing', ['hours_played' => 10]);
        $this->entry('finished', ['hours_played' => 25]);
        $this->entry('wishlist');
        Review::factory()->create(['user_id' => $this->user->id, 'rating' => 7]);
        Review::factory()->create(['user_id' => $this->user->id, 'rating' => 8]);
        $this->entry('playing', ['hours_played' => 100])->update(['user_id' => User::factory()->create()->id]);

        $tiles = $this->actingAs($this->user)->get('/dashboard')->viewData('tiles');

        $this->assertSame(3, $tiles['games']);
        $this->assertSame(35, $tiles['hours']);
        $this->assertSame(1, $tiles['finished']);
        $this->assertSame(7.5, $tiles['avg_rating']);
        $this->assertSame(2, $tiles['reviews']);
    }

    public function test_games_per_status_in_fixed_order_with_zeros(): void
    {
        $this->entry('playing');
        $this->entry('playing');
        $this->entry('dropped');

        $chart = $this->actingAs($this->user)->get('/dashboard')->viewData('charts')['status'];

        $this->assertSame(['Wishlist', 'Playing', 'Finished', 'Dropped'], $chart['labels']);
        $this->assertSame([0, 2, 0, 1], $chart['data']);
    }

    public function test_finished_per_month_covers_the_last_12_months(): void
    {
        $this->entry('finished', ['finished_at' => '2026-12-01']);
        $this->entry('finished', ['finished_at' => '2026-12-10']);
        $this->entry('finished', ['finished_at' => '2026-01-31']); // first month in range
        $this->entry('finished', ['finished_at' => '2025-12-31']); // too old
        $this->entry('playing', ['finished_at' => '2026-06-15']);  // not finished any more

        $chart = $this->actingAs($this->user)->get('/dashboard')->viewData('charts')['finished'];

        $this->assertCount(12, $chart['labels']);
        $this->assertSame('Jan 2026', $chart['labels'][0]);
        $this->assertSame('Dec 2026', $chart['labels'][11]);
        $this->assertSame([1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2], $chart['data']);
    }

    public function test_top_five_genres(): void
    {
        $genres = collect(['Action', 'RPG', 'Puzzle', 'Shooter', 'Strategy', 'Simulation'])
            ->mapWithKeys(fn ($name) => [$name => Genre::factory()->create(['name' => $name])]);

        // Action x3, RPG x2, the rest x1; Simulation is 6th alphabetically among the 1s.
        foreach ([['Action', 'RPG'], ['Action', 'RPG', 'Puzzle'], ['Action', 'Shooter'], ['Strategy', 'Simulation']] as $names) {
            $game = Game::factory()->create();
            $game->genres()->attach($genres->only($names)->pluck('id'));
            $this->entry('playing', ['game_id' => $game->id]);
        }

        $chart = $this->actingAs($this->user)->get('/dashboard')->viewData('charts')['genres'];

        $this->assertSame(['Action', 'RPG', 'Puzzle', 'Shooter', 'Simulation'], $chart['labels']);
        $this->assertSame([3, 2, 1, 1, 1], $chart['data']);
    }

    public function test_chart_data_is_printed_for_chart_js(): void
    {
        $this->entry('finished');

        $this->actingAs($this->user)->get('/dashboard')
            ->assertSee('window.dashboardCharts = {', false)
            ->assertSee('id="finished-chart"', false);
    }
}
