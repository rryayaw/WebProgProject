<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminGameTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->admin()->create();
    }

    private function validInput(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Outer Wilds',
            'description' => 'Explore a solar system stuck in a 22-minute time loop.',
            'release_year' => 2019,
        ], $overrides);
    }

    public function test_regular_users_cannot_manage_games(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->get('/admin/games')->assertForbidden();
        $this->actingAs($user)->post('/admin/games', $this->validInput())->assertForbidden();
        $this->actingAs($user)->delete("/admin/games/{$game->slug}")->assertForbidden();

        $this->assertModelExists($game);
    }

    public function test_index_lists_and_searches_games(): void
    {
        Game::factory()->create(['title' => 'Hades']);
        Game::factory()->create(['title' => 'Celeste']);

        $this->actingAs($this->admin)->get('/admin/games')->assertOk()->assertSee('Hades')->assertSee('Celeste');
        $this->actingAs($this->admin)->get('/admin/games?q=had')->assertSee('Hades')->assertDontSee('Celeste');
        $this->actingAs($this->admin)->get('/admin/games?q[]=x')->assertOk();
        $this->actingAs($this->admin)->get('/admin/reviews?q[]=x')->assertOk();
    }

    public function test_admin_can_add_a_game_with_cover_genres_and_platforms(): void
    {
        $genres = Genre::factory()->count(2)->create();
        $platform = Platform::factory()->create();

        $this->actingAs($this->admin)->get('/admin/games/create')->assertOk();

        $this->actingAs($this->admin)->post('/admin/games', $this->validInput([
            'cover' => UploadedFile::fake()->image('cover.jpg', 600, 900),
            'genres' => $genres->pluck('id')->all(),
            'platforms' => [$platform->id],
            'developer' => 'Mobius Digital',
            'publisher' => 'Annapurna Interactive',
            'about' => 'You wake up at the start of a 22-minute time loop.',
        ]))->assertRedirect('/admin/games');

        $game = Game::where('title', 'Outer Wilds')->firstOrFail();
        $this->assertSame('outer-wilds', $game->slug);
        $this->assertSame('Mobius Digital', $game->developer);
        $this->assertSame('Annapurna Interactive', $game->publisher);
        $this->assertSame('You wake up at the start of a 22-minute time loop.', $game->about);
        $this->assertStringStartsWith('covers/', $game->cover_image);
        Storage::disk('public')->assertExists($game->cover_image);
        $this->assertEqualsCanonicalizing($genres->pluck('id')->all(), $game->genres->pluck('id')->all());
        $this->assertSame([$platform->id], $game->platforms->pluck('id')->all());
    }

    public function test_slugs_are_made_unique(): void
    {
        Game::factory()->create(['title' => 'Doom', 'slug' => 'doom']);

        $this->actingAs($this->admin)->post('/admin/games', $this->validInput(['title' => 'Doom']));

        $this->assertDatabaseHas('games', ['slug' => 'doom-2']);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->actingAs($this->admin)->post('/admin/games', [
            'title' => '',
            'description' => '',
            'release_year' => 1800,
            'cover' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
            'genres' => [999],
            'developer' => str_repeat('x', 256),
        ])->assertSessionHasErrors(['title', 'description', 'release_year', 'cover', 'genres.0', 'developer']);

        $this->assertDatabaseCount('games', 0);
    }

    public function test_covers_over_2mb_are_rejected(): void
    {
        $this->actingAs($this->admin)->post('/admin/games', $this->validInput([
            'cover' => UploadedFile::fake()->image('big.jpg')->size(3000),
        ]))->assertSessionHasErrors('cover');
    }

    public function test_admin_can_edit_a_game_and_replace_its_cover(): void
    {
        $old = UploadedFile::fake()->image('old.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['cover_image' => $old]);
        $game->genres()->attach(Genre::factory()->create());
        $newGenre = Genre::factory()->create();

        $this->actingAs($this->admin)->get("/admin/games/{$game->slug}/edit")->assertOk()->assertSee($game->title);

        $this->actingAs($this->admin)->put("/admin/games/{$game->slug}", $this->validInput([
            'slug' => $game->slug,
            'cover' => UploadedFile::fake()->image('new.jpg'),
            'genres' => [$newGenre->id],
        ]))->assertRedirect('/admin/games');

        $game->refresh();
        $this->assertSame('Outer Wilds', $game->title);
        $this->assertNotSame($old, $game->cover_image);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($game->cover_image);
        $this->assertSame([$newGenre->id], $game->genres->pluck('id')->all());
    }

    public function test_keeping_a_games_own_slug_is_allowed(): void
    {
        $game = Game::factory()->create(['slug' => 'keep-me']);

        $this->actingAs($this->admin)
            ->put('/admin/games/keep-me', $this->validInput(['slug' => 'keep-me']))
            ->assertSessionHasNoErrors();

        $this->assertSame('keep-me', $game->fresh()->slug);
    }

    public function test_admin_can_remove_an_uploaded_cover(): void
    {
        $path = UploadedFile::fake()->image('c.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['cover_image' => $path]);

        $this->actingAs($this->admin)->put("/admin/games/{$game->slug}", $this->validInput([
            'slug' => $game->slug,
            'remove_cover' => '1',
        ]));

        $this->assertNull($game->fresh()->cover_image);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_deleting_a_game_removes_its_reviews_backlog_entries_and_cover(): void
    {
        $path = UploadedFile::fake()->image('c.jpg')->store('covers', 'public');
        $game = Game::factory()->create(['cover_image' => $path]);
        Review::factory()->create(['game_id' => $game->id]);
        UserGame::factory()->create(['game_id' => $game->id]);

        $this->actingAs($this->admin)->delete("/admin/games/{$game->slug}")->assertRedirect('/admin/games');

        $this->assertModelMissing($game);
        $this->assertDatabaseCount('reviews', 0);
        $this->assertDatabaseCount('user_games', 0);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_seeded_covers_are_never_deleted_from_disk(): void
    {
        $game = Game::factory()->create(['cover_image' => 'images/covers/elden-ring.jpg']);

        $this->actingAs($this->admin)->delete("/admin/games/{$game->slug}");

        $this->assertFileExists(public_path('images/covers/elden-ring.jpg'));
    }
}
