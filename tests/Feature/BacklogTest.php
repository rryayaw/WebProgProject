<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BacklogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_a_login_prompt_and_cannot_add(): void
    {
        $game = Game::factory()->create();

        $this->get("/games/{$game->slug}")->assertSee('to add this game to your backlog');
        $this->post('/backlog', ['game_id' => $game->id, 'status' => 'playing'])->assertRedirect('/login');

        $this->assertDatabaseCount('user_games', 0);
    }

    public function test_logging_in_from_a_game_page_returns_to_it(): void
    {
        $game = Game::factory()->create();
        $user = User::factory()->create();

        $this->get("/games/{$game->slug}");

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect("/games/{$game->slug}");
    }

    public function test_a_user_can_add_a_game_then_change_its_status_without_duplicates(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->from("/games/{$game->slug}")
            ->post('/backlog', ['game_id' => $game->id, 'status' => 'wishlist'])
            ->assertRedirect("/games/{$game->slug}")
            ->assertSessionHas('success');

        $this->actingAs($user)->post('/backlog', ['game_id' => $game->id, 'status' => 'playing']);

        $this->assertDatabaseCount('user_games', 1);
        $this->assertSame('playing', $user->userGames()->first()->status);
    }

    public function test_the_game_page_shows_the_current_entry(): void
    {
        $entry = UserGame::factory()->status('playing')->create(['hours_played' => 12]);

        $this->actingAs($entry->user)->get("/games/{$entry->game->slug}")
            ->assertSee('Your backlog')
            ->assertSee('12 hours played')
            // The status switcher marks the current status as the pressed segment.
            ->assertSee('name="status" value="playing" aria-pressed="true"', false)
            ->assertSee('name="status" value="wishlist" aria-pressed="false"', false);
    }

    public function test_finishing_a_game_sets_finished_at_to_today_only_when_empty(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->post('/backlog', ['game_id' => $game->id, 'status' => 'finished']);
        $this->assertTrue($user->userGames()->first()->finished_at->isToday());

        $earlier = UserGame::factory()->status('playing')->create();
        $earlier->update(['finished_at' => '2026-01-15']);
        $this->actingAs($earlier->user)->patch("/backlog/{$earlier->id}", ['status' => 'finished']);
        $this->assertSame('2026-01-15', $earlier->fresh()->finished_at->toDateString());
    }

    public function test_invalid_status_or_game_is_rejected(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->post('/backlog', ['game_id' => $game->id, 'status' => 'beaten'])
            ->assertSessionHasErrors('status');
        $this->actingAs($user)->post('/backlog', ['game_id' => 9999, 'status' => 'playing'])
            ->assertSessionHasErrors('game_id');

        $this->assertDatabaseCount('user_games', 0);
    }

    public function test_owner_can_update_hours_and_remove_the_entry(): void
    {
        $entry = UserGame::factory()->status('playing')->create();

        $this->actingAs($entry->user)->patch("/backlog/{$entry->id}", ['hours_played' => 42])
            ->assertSessionHasNoErrors();
        $this->assertSame(42, $entry->fresh()->hours_played);

        $this->actingAs($entry->user)->delete("/backlog/{$entry->id}")->assertSessionHas('success');
        $this->assertModelMissing($entry);
    }

    public function test_others_cannot_touch_someone_elses_entry(): void
    {
        $entry = UserGame::factory()->status('playing')->create(['hours_played' => 5]);

        foreach ([User::factory()->create(), User::factory()->admin()->create()] as $other) {
            $this->actingAs($other)->patch("/backlog/{$entry->id}", ['hours_played' => 999])->assertForbidden();
            $this->actingAs($other)->delete("/backlog/{$entry->id}")->assertForbidden();
        }

        $this->assertSame(5, $entry->fresh()->hours_played);
    }
}
