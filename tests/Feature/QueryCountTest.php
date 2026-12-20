<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Review;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The browsing pages run the same number of queries however many games,
 * reviews and members they show (no query per row).
 * The home page and /reviews have their own checks in HomeTest and
 * ReviewsPageTest.
 */
class QueryCountTest extends TestCase
{
    use RefreshDatabase;

    /** Adds rated games with genres and members. */
    private function addContent(int $games): void
    {
        $genre = Genre::factory()->create();

        Game::factory()->count($games)->create()->each(function (Game $game) use ($genre) {
            $game->genres()->attach($genre);
            Review::factory()->count(2)->create(['game_id' => $game->id]);
            UserGame::factory()->create(['game_id' => $game->id]);
        });
    }

    private function queriesFor(string $url): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get($url)->assertOk();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }

    /**
     * @return array<string, array{string}>
     */
    public static function listPages(): array
    {
        return [
            'top by score' => ['/top'],
            'top by popularity' => ['/top?by=popularity'],
            'catalog posters' => ['/games'],
            'catalog list' => ['/games?view=list'],
            'catalog by members' => ['/games?view=list&sort=popular'],
        ];
    }

    #[DataProvider('listPages')]
    public function test_list_pages_do_not_run_a_query_per_game(string $url): void
    {
        $this->addContent(2);
        $fewer = $this->queriesFor($url);

        $this->addContent(8);

        $this->assertSame($fewer, $this->queriesFor($url));
    }

    public function test_the_game_page_does_not_run_a_query_per_review_or_member(): void
    {
        $game = Game::factory()->create();
        Review::factory()->count(2)->create(['game_id' => $game->id]);
        UserGame::factory()->count(2)->create(['game_id' => $game->id]);
        $url = route('games.show', $game);

        $fewer = $this->queriesFor($url);

        Review::factory()->count(10)->create(['game_id' => $game->id]);
        UserGame::factory()->count(10)->create(['game_id' => $game->id]);
        $this->addContent(5);

        $this->assertSame($fewer, $this->queriesFor($url));
    }
}
