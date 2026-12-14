<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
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
}
