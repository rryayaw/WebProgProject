<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_browse_the_catalog(): void
    {
        Game::factory()->create(['title' => 'Hades']);

        $this->get('/games')->assertOk()->assertSee('Hades')->assertSee('1 game');
    }

    public function test_search_by_title(): void
    {
        Game::factory()->create(['title' => 'Hollow Knight']);
        Game::factory()->create(['title' => 'Celeste']);

        $this->get('/games?q=hollow')->assertSee('Hollow Knight')->assertDontSee('Celeste');
    }

    public function test_filter_by_genre_and_platform_combined_with_search(): void
    {
        $rpg = Genre::factory()->create(['name' => 'RPG']);
        $pc = Platform::factory()->create(['name' => 'PC']);

        $match = Game::factory()->create(['title' => 'Elden Ring']);
        $match->genres()->attach($rpg);
        $match->platforms()->attach($pc);

        $wrongPlatform = Game::factory()->create(['title' => 'Elden Console Only']);
        $wrongPlatform->genres()->attach($rpg);

        $wrongGenre = Game::factory()->create(['title' => 'Elden Puzzler']);
        $wrongGenre->platforms()->attach($pc);

        Game::factory()->create(['title' => 'Unrelated'])->genres()->attach($rpg);

        $this->get("/games?q=elden&genre={$rpg->id}&platform={$pc->id}")
            ->assertSee('Elden Ring')
            ->assertDontSee('Elden Console Only')
            ->assertDontSee('Elden Puzzler')
            ->assertDontSee('Unrelated');
    }

    public function test_sort_options(): void
    {
        $old = Game::factory()->create(['title' => 'Bravo', 'release_year' => 2001]);
        $new = Game::factory()->create(['title' => 'Charlie', 'release_year' => 2023]);
        $unrated = Game::factory()->create(['title' => 'Alpha', 'release_year' => 2010]);
        Review::factory()->create(['game_id' => $old->id, 'rating' => 10]);
        Review::factory()->create(['game_id' => $new->id, 'rating' => 6]);

        $this->get('/games')->assertSeeInOrder(['Charlie', 'Alpha', 'Bravo']);
        $this->get('/games?sort=title')->assertSeeInOrder(['Alpha', 'Bravo', 'Charlie']);
        $this->get('/games?sort=top_rated')->assertSeeInOrder(['Bravo', 'Charlie', 'Alpha']);
    }

    public function test_unknown_sort_values_fall_back_to_newest(): void
    {
        Game::factory()->create();

        $this->get('/games?sort=drop_table')->assertOk();
        $this->get('/games?sort[]=x')->assertOk();
        $this->get('/games?q[]=x&genre[]=1')->assertOk();
    }

    public function test_twelve_per_page_and_filters_survive_pagination(): void
    {
        $genre = Genre::factory()->create();
        $genre->games()->attach(Game::factory()->count(13)->create());

        $response = $this->get("/games?genre={$genre->id}&sort=title");

        $this->assertCount(12, $response->viewData('games')->items());
        $response->assertSee("genre={$genre->id}&amp;sort=title&amp;page=2", false);

        $this->assertCount(1, $this->get("/games?genre={$genre->id}&sort=title&page=2")->viewData('games')->items());
    }

    public function test_empty_state(): void
    {
        $this->get('/games?q=nothing-like-this')->assertOk()->assertSee('No games match your filters.');
    }

    public function test_game_page_shows_details_and_average_rating(): void
    {
        $game = Game::factory()->create(['title' => 'Portal 2', 'slug' => 'portal-2']);
        $game->genres()->attach(Genre::factory()->create(['name' => 'Puzzle']));
        Review::factory()->create(['game_id' => $game->id, 'rating' => 9]);
        Review::factory()->create(['game_id' => $game->id, 'rating' => 8]);

        $this->get('/games/portal-2')
            ->assertOk()
            ->assertSee('Portal 2')
            ->assertSee('Puzzle')
            ->assertSee('8.5/10')
            ->assertSee('from 2 reviews');
    }

    public function test_unknown_game_returns_404(): void
    {
        $this->get('/games/does-not-exist')->assertNotFound();
    }

    public function test_sort_by_members_and_by_recently_added(): void
    {
        $popular = Game::factory()->create(['title' => 'Popular', 'created_at' => now()->subDays(10)]);
        Game::factory()->create(['title' => 'Fresh', 'created_at' => now()]);
        Game::factory()->create(['title' => 'Middle', 'created_at' => now()->subDays(5)]);
        UserGame::factory()->count(2)->create(['game_id' => $popular->id]);

        $this->get('/games?sort=popular')->assertSeeInOrder(['Popular', 'Fresh', 'Middle']);
        $this->get('/games?sort=added')->assertSeeInOrder(['Fresh', 'Middle', 'Popular']);
    }

    public function test_list_view_shows_a_table_with_25_per_page(): void
    {
        Game::factory()->count(26)->create();
        $game = Game::factory()->create(['title' => 'Zzz Listed Game']);
        UserGame::factory()->count(3)->create(['game_id' => $game->id]);

        $response = $this->get('/games?view=list&sort=popular');

        $this->assertCount(25, $response->viewData('games')->items());
        $response->assertSee('<table class="gt-table gt-gtable">', false)
            ->assertSee('Zzz Listed Game')
            ->assertSeeInOrder(['Reviews</th>', 'aria-sort="descending"', 'Members</th>'], false)
            ->assertSee('view=list&amp;sort=popular&amp;page=2', false);
    }

    public function test_list_view_is_kept_by_filters_and_unknown_views_fall_back_to_posters(): void
    {
        $genre = Genre::factory()->create();
        Game::factory()->create()->genres()->attach($genre);

        $this->get("/games?view=list&genre={$genre->id}")
            ->assertSee('<input type="hidden" name="view" value="list">', false)
            ->assertSee('href="'.route('games.index', ['view' => 'list']).'"', false);

        $this->get('/games?view=tiles')->assertOk()->assertViewHas('view', 'grid');
    }
}
