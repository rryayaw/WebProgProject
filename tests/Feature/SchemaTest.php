<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_the_demo_data(): void
    {
        $this->seed();

        $this->assertSame(40, Game::count());
        $this->assertSame(8, Genre::count());
        $this->assertSame(11, User::count());
        $this->assertTrue(User::where('email', 'admin@demo.test')->first()->isAdmin());
        $this->assertFalse(User::where('email', 'user1@demo.test')->first()->isAdmin());
        $this->assertGreaterThan(0, UserGame::count());
        $this->assertGreaterThan(0, Review::count());
    }

    public function test_every_seeded_game_has_a_cover_that_exists(): void
    {
        $this->seed(\Database\Seeders\CatalogSeeder::class);

        foreach (Game::all() as $game) {
            $this->assertSame("images/covers/{$game->slug}.jpg", $game->cover_image);
            $this->assertFileExists(public_path($game->cover_image));
            $this->assertSame(asset($game->cover_image), $game->cover_url);
            $this->assertNotEmpty($game->about, "{$game->title} has no about text");
        }
    }

    public function test_cover_url_handles_uploads_and_missing_covers(): void
    {
        $this->assertSame(asset('storage/covers/abc.jpg'), Game::factory()->make(['cover_image' => 'covers/abc.jpg'])->cover_url);
        $this->assertNull(Game::factory()->make(['cover_image' => null])->cover_url);
    }

    public function test_games_are_routed_by_slug(): void
    {
        $game = Game::factory()->create(['slug' => 'elden-ring']);

        $this->assertSame('elden-ring', $game->getRouteKey());
    }

    public function test_a_user_can_review_a_game_only_once(): void
    {
        $review = Review::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);

        Review::factory()->create([
            'user_id' => $review->user_id,
            'game_id' => $review->game_id,
        ]);
    }

    public function test_a_game_can_be_in_a_backlog_only_once(): void
    {
        $entry = UserGame::factory()->create();

        $this->expectException(UniqueConstraintViolationException::class);

        UserGame::factory()->create([
            'user_id' => $entry->user_id,
            'game_id' => $entry->game_id,
        ]);
    }

    public function test_backlog_fields_are_available_on_the_pivot(): void
    {
        $entry = UserGame::factory()->status('finished')->create();

        $game = $entry->user->games()->first();

        $this->assertSame('finished', $game->pivot->status);
        $this->assertNotNull($game->pivot->finished_at);
    }

    public function test_average_rating(): void
    {
        $game = Game::factory()->create();
        Review::factory()->create(['game_id' => $game->id, 'rating' => 7]);
        Review::factory()->create(['game_id' => $game->id, 'rating' => 8]);

        $this->assertSame(7.5, $game->averageRating());
        $this->assertNull(Game::factory()->create()->averageRating());
    }

    public function test_deleting_a_game_removes_its_pivots_backlog_entries_and_reviews(): void
    {
        $game = Game::factory()->create();
        $game->genres()->attach(Genre::factory()->create());
        UserGame::factory()->create(['game_id' => $game->id]);
        Review::factory()->create(['game_id' => $game->id]);

        $game->delete();

        $this->assertDatabaseCount('game_genre', 0);
        $this->assertDatabaseCount('user_games', 0);
        $this->assertDatabaseCount('reviews', 0);
    }
}
