<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BacklogPageTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    private function entry(string $status, string $title): UserGame
    {
        return UserGame::factory()->status($status)->create([
            'user_id' => $this->user->id,
            'game_id' => Game::factory()->create(['title' => $title])->id,
        ]);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/backlog')->assertRedirect('/login');
    }

    public function test_empty_backlog_shows_a_link_to_browse_games(): void
    {
        $this->actingAs($this->user)->get('/backlog')
            ->assertOk()
            ->assertSee('Your backlog is empty.')
            ->assertSee(route('games.index'));
    }

    public function test_all_tab_lists_only_my_games_with_counts_per_status(): void
    {
        $this->entry('playing', 'Hades');
        $this->entry('playing', 'Celeste');
        $this->entry('finished', 'Portal 2');
        UserGame::factory()->create(['game_id' => Game::factory()->create(['title' => 'Someone Elses Game'])->id]);

        $response = $this->actingAs($this->user)->get('/backlog')->assertOk();

        $response->assertSee('Hades')->assertSee('Celeste')->assertSee('Portal 2')
            ->assertDontSee('Someone Elses Game');
        $this->assertSame(3, $response->viewData('total'));
        $this->assertEquals(2, $response->viewData('counts')['playing']);
        $this->assertEquals(1, $response->viewData('counts')['finished']);
    }

    public function test_status_tab_filters_the_list(): void
    {
        $this->entry('playing', 'Hades');
        $this->entry('wishlist', 'Celeste');

        $this->actingAs($this->user)->get('/backlog?status=playing')
            ->assertSee('Hades')
            ->assertDontSee('Celeste');

        $this->actingAs($this->user)->get('/backlog?status=dropped')
            ->assertSee('No games marked as dropped.');
    }

    public function test_unknown_status_shows_all(): void
    {
        $this->entry('playing', 'Hades');

        $this->actingAs($this->user)->get('/backlog?status=nonsense')->assertOk()->assertSee('Hades');
        $this->actingAs($this->user)->get('/backlog?status[]=x')->assertOk()->assertSee('Hades');
    }

    public function test_hours_and_status_can_be_edited_inline(): void
    {
        $entry = $this->entry('playing', 'Hades');

        $this->actingAs($this->user)->from('/backlog?status=playing')
            ->patch("/backlog/{$entry->id}", ['status' => 'finished', 'hours_played' => 55])
            ->assertRedirect('/backlog?status=playing');

        $entry->refresh();
        $this->assertSame('finished', $entry->status);
        $this->assertSame(55, $entry->hours_played);
        $this->assertTrue($entry->finished_at->isToday());
    }

    public function test_invalid_hours_show_an_error_on_that_row_only(): void
    {
        $bad = $this->entry('playing', 'Hades');
        $this->entry('playing', 'Celeste');

        $this->actingAs($this->user)->from('/backlog')
            ->patch("/backlog/{$bad->id}", ['status' => 'playing', 'hours_played' => -3])
            ->assertSessionHasErrorsIn("entry{$bad->id}", 'hours_played');

        $page = $this->actingAs($this->user)->get('/backlog');
        $this->assertSame(1, substr_count($page->getContent(), 'must be at least 0'));
    }

    public function test_navbar_link_only_for_logged_in_users(): void
    {
        $this->get('/')->assertDontSee('My backlog');
        $this->actingAs($this->user)->get('/')->assertSee('My backlog');
    }
}
