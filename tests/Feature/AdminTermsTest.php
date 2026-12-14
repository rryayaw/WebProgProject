<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Genres and platforms share the same admin pages, so both are tested here.
 */
class AdminTermsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_regular_users_cannot_manage_genres_or_platforms(): void
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create();

        $this->actingAs($user)->get('/admin/genres')->assertForbidden();
        $this->actingAs($user)->post('/admin/platforms', ['name' => 'Hack'])->assertForbidden();
        $this->actingAs($user)->delete("/admin/genres/{$genre->id}")->assertForbidden();

        $this->assertDatabaseCount('platforms', 0);
        $this->assertDatabaseHas('genres', ['id' => $genre->id]);
    }

    public function test_index_lists_names_with_game_counts(): void
    {
        $genre = Genre::factory()->create(['name' => 'Roguelike']);
        $genre->games()->attach(Game::factory()->count(2)->create());

        $this->actingAs($this->admin())->get('/admin/genres')
            ->assertOk()
            ->assertSee('Roguelike')
            ->assertSeeInOrder(['Roguelike', '2']);
    }

    public function test_admin_can_add_a_genre_and_a_platform(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/genres', ['name' => 'Horror'])
            ->assertRedirect('/admin/genres');
        $this->actingAs($admin)->post('/admin/platforms', ['name' => 'Steam Deck'])
            ->assertRedirect('/admin/platforms');

        $this->assertDatabaseHas('genres', ['name' => 'Horror']);
        $this->assertDatabaseHas('platforms', ['name' => 'Steam Deck']);
    }

    public function test_names_must_be_unique(): void
    {
        Genre::factory()->create(['name' => 'Horror']);

        $this->actingAs($this->admin())->post('/admin/genres', ['name' => 'Horror'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('genres', 1);
    }

    public function test_admin_can_rename(): void
    {
        $platform = Platform::factory()->create(['name' => 'Old']);
        $admin = $this->admin();

        $this->actingAs($admin)->get("/admin/platforms/{$platform->id}/edit")->assertOk()->assertSee('Old');
        $this->actingAs($admin)->put("/admin/platforms/{$platform->id}", ['name' => 'New'])
            ->assertRedirect('/admin/platforms');

        $this->assertSame('New', $platform->fresh()->name);
    }

    public function test_deleting_a_genre_keeps_its_games(): void
    {
        $genre = Genre::factory()->create();
        $game = Game::factory()->create();
        $genre->games()->attach($game);

        $this->actingAs($this->admin())->delete("/admin/genres/{$genre->id}")
            ->assertRedirect('/admin/genres');

        $this->assertModelMissing($genre);
        $this->assertModelExists($game);
        $this->assertDatabaseCount('game_genre', 0);
    }
}
