<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UI states worth pinning down: the custom 404, the game page's
 * status switcher and hours form, the review editor reopening after a failed
 * edit, the home "Continue playing" row, the dashboard's "Recently finished"
 * shelf and the admin overview numbers.
 */
class UiStatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_pages_use_the_custom_404(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee("This level doesn't exist.")
            ->assertSee('action="'.route('games.index').'"', false);
    }

    public function test_the_status_switcher_offers_every_status_when_the_game_is_not_logged(): void
    {
        $game = Game::factory()->create();

        $response = $this->actingAs(User::factory()->create())->get("/games/{$game->slug}")
            ->assertSee('Add to your backlog')
            ->assertDontSee('aria-pressed="true"', false);

        foreach (UserGame::STATUSES as $status) {
            $response->assertSee('name="status" value="'.$status.'" aria-pressed="false"', false);
        }
    }

    public function test_hours_can_be_updated_from_the_game_page(): void
    {
        $entry = UserGame::factory()->status('playing')->create(['hours_played' => 3]);
        $page = "/games/{$entry->game->slug}";

        $this->actingAs($entry->user)->get($page)
            ->assertSee('action="'.route('backlog.update', $entry).'"', false)
            ->assertSee('name="hours_played"', false);

        $this->actingAs($entry->user)->from($page)
            ->patch("/backlog/{$entry->id}", ['hours_played' => 40])
            ->assertRedirect($page);

        $this->assertSame(40, $entry->fresh()->hours_played);
        $this->assertSame('playing', $entry->fresh()->status);
    }

    public function test_invalid_hours_on_the_game_page_reopen_the_hours_form_with_the_error(): void
    {
        $entry = UserGame::factory()->status('playing')->create();
        $page = "/games/{$entry->game->slug}";

        $this->actingAs($entry->user)->from($page)->patch("/backlog/{$entry->id}", ['hours_played' => -1]);

        $this->actingAs($entry->user)->get($page)
            ->assertSee('id="hours-error"', false)
            ->assertSee('aria-describedby="hours-error"', false)
            ->assertSee('must be at least 0');
    }

    public function test_a_failed_review_edit_reopens_the_editor_with_the_errors(): void
    {
        $review = Review::factory()->create(['rating' => 6]);
        $page = "/games/{$review->game->slug}";

        $this->actingAs($review->user)->from($page)
            ->patch("/reviews/{$review->id}", ['rating' => 11, 'body' => 'short'])
            ->assertSessionHasErrorsIn('review', ['rating', 'body']);

        $this->actingAs($review->user)->get($page)
            ->assertSee('aria-expanded="true" aria-controls="edit-review"', false)
            ->assertSee('id="edit-rating-error"', false)
            ->assertSee('id="edit-body-error"', false);

        $this->assertSame(6, $review->fresh()->rating);
    }

    public function test_home_shows_continue_playing_only_to_users_who_are_playing_something(): void
    {
        $entry = UserGame::factory()->status('playing')->create();
        UserGame::factory()->status('wishlist')->create(['user_id' => $entry->user_id]);

        $this->get('/')->assertDontSee('Continue playing');

        $this->actingAs($entry->user)->get('/')
            ->assertSee('Continue playing')
            ->assertSee($entry->game->title);

        $this->actingAs(User::factory()->create())->get('/')->assertDontSee('Continue playing');
    }

    public function test_dashboard_shows_recently_finished_games(): void
    {
        $finished = UserGame::factory()->status('finished')->create(['finished_at' => now()->subDays(3)]);
        $playing = UserGame::factory()->status('playing')->create(['user_id' => $finished->user_id]);

        $response = $this->actingAs($finished->user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Recently finished');

        $this->assertTrue($response->viewData('recentlyFinished')->contains($finished));
        $this->assertFalse($response->viewData('recentlyFinished')->contains($playing));
    }

    public function test_admin_overview_shows_catalog_numbers(): void
    {
        Game::factory()->count(3)->create();
        Game::factory()->create(['cover_image' => null]);

        $response = $this->actingAs(User::factory()->admin()->create())->get('/admin')
            ->assertOk()
            ->assertSee('Catalog health');

        $this->assertSame(4, $response->viewData('stats')['games']);
        $this->assertSame(Game::whereNull('cover_image')->count(), $response->viewData('stats')['missingCovers']);
    }
}
