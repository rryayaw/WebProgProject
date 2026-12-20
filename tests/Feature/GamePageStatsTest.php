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

    public function test_score_rank_and_backlog_count(): void
    {
        $best = Game::factory()->create(['title' => 'Best Game']);
        Review::factory()->create(['game_id' => $best->id, 'rating' => 10]);
        Review::factory()->create(['game_id' => $best->id, 'rating' => 10]);

        $game = Game::factory()->create(['title' => 'Our Game']);
        Review::factory()->create(['game_id' => $game->id, 'rating' => 8]);
        Review::factory()->create(['game_id' => $game->id, 'rating' => 7]);
        UserGame::factory()->status('finished')->create(['game_id' => $game->id, 'hours_played' => 30]);
        UserGame::factory()->status('playing')->create(['game_id' => $game->id]);
        UserGame::factory()->status('wishlist')->create(['game_id' => $game->id]);

        $this->get("/games/{$game->slug}")
            ->assertOk()
            ->assertViewHas('scoreRank', 2)
            ->assertSee('7.5/10')
            ->assertSee('#2')
            ->assertSee(route('top').'#rank-2', false)
            ->assertSeeText('In 3 backlogs')
            // Only score and rank: no popularity, members, hours or status breakdown.
            ->assertDontSeeText('Popularity')
            ->assertDontSeeText('Members')
            ->assertDontSeeText('Avg. hours')
            ->assertDontSee('gt-gstatus', false);
    }

    public function test_a_game_with_too_few_reviews_is_not_ranked(): void
    {
        $game = Game::factory()->create();
        Review::factory()->create(['game_id' => $game->id, 'rating' => 10]);

        $this->get("/games/{$game->slug}")
            ->assertViewHas('scoreRank', null)
            ->assertSee('Needs 2 reviews')
            ->assertSeeText("Not in anyone's backlog yet", false);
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

    public function test_game_info_lists_synopsis_studios_release_genres_and_platforms(): void
    {
        $game = Game::factory()->create([
            'description' => 'A bug knight explores a ruined kingdom.',
            'developer' => 'Team Cherry',
            'publisher' => 'Team Cherry Publishing',
            'release_year' => 2017,
        ]);
        $game->genres()->attach(Genre::factory()->create(['name' => 'Metroidvania']));
        $game->platforms()->attach(Platform::factory()->create(['name' => 'Switch']));

        $this->get("/games/{$game->slug}")
            ->assertSeeInOrder([
                'Game info', 'Synopsis', 'A bug knight explores a ruined kingdom.',
                'Developer', 'Team Cherry', 'Publisher', 'Team Cherry Publishing',
                'Release year', '2017', 'Genre', 'Metroidvania', 'Platform', 'Switch',
            ]);
    }

    public function test_the_synopsis_is_the_full_about_text_when_there_is_one(): void
    {
        $game = Game::factory()->create([
            'description' => 'One-line summary.',
            'about' => 'A much longer write-up of the game.',
        ]);

        $this->get("/games/{$game->slug}")
            ->assertSeeInOrder(['One-line summary.', 'Synopsis', 'A much longer write-up of the game.']);
    }

    public function test_game_info_leaves_out_unknown_developer_and_publisher(): void
    {
        $game = Game::factory()->create(['developer' => null, 'publisher' => null]);

        $this->get("/games/{$game->slug}")
            ->assertSeeText('Game info')
            ->assertDontSeeText('Developer')
            ->assertDontSeeText('Publisher');
    }

    public function test_reviews_are_listed_newest_first(): void
    {
        $game = Game::factory()->create();
        Review::factory()->create(['game_id' => $game->id, 'body' => 'Written last week.', 'created_at' => now()->subWeek()]);
        Review::factory()->create(['game_id' => $game->id, 'body' => 'Written yesterday.', 'created_at' => now()->subDay()]);

        $this->get("/games/{$game->slug}")->assertSeeInOrder(['Written yesterday.', 'Written last week.']);
    }
}
