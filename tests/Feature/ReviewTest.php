<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private const BODY = 'Loved the art style and the tight controls.';

    public function test_guests_see_reviews_but_cannot_post(): void
    {
        $review = Review::factory()->create(['body' => self::BODY]);

        $this->get("/games/{$review->game->slug}")
            ->assertSee(self::BODY)
            ->assertSee($review->user->name)
            ->assertDontSee('Write a review');

        $this->post("/games/{$review->game->slug}/reviews", ['rating' => 8, 'body' => self::BODY])
            ->assertRedirect('/login');
    }

    public function test_a_user_can_post_a_review(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->get("/games/{$game->slug}")->assertSee('Write a review');

        $this->actingAs($user)->post("/games/{$game->slug}/reviews", ['rating' => 9, 'body' => self::BODY])
            ->assertRedirect("/games/{$game->slug}#reviews")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', ['user_id' => $user->id, 'game_id' => $game->id, 'rating' => 9]);

        $this->actingAs($user)->get("/games/{$game->slug}")
            ->assertSee('Your review')
            ->assertDontSee('Write a review');
    }

    public function test_review_validation(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->post("/games/{$game->slug}/reviews", ['rating' => 11, 'body' => 'Too short'])
            ->assertSessionHasErrorsIn('review', ['rating', 'body']);
        $this->actingAs($user)->post("/games/{$game->slug}/reviews", ['rating' => 0, 'body' => ''])
            ->assertSessionHasErrorsIn('review', ['rating', 'body']);

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_a_user_cannot_review_the_same_game_twice(): void
    {
        $review = Review::factory()->create();

        $this->actingAs($review->user)
            ->post("/games/{$review->game->slug}/reviews", ['rating' => 5, 'body' => self::BODY])
            ->assertSessionHasErrorsIn('review', ['game_id']);

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_the_author_can_edit_and_delete_their_review(): void
    {
        $review = Review::factory()->create(['rating' => 4]);

        $this->actingAs($review->user)->patch("/reviews/{$review->id}", ['rating' => 7, 'body' => self::BODY])
            ->assertRedirect("/games/{$review->game->slug}#reviews");
        $this->assertSame(7, $review->fresh()->rating);
        $this->assertSame(self::BODY, $review->fresh()->body);

        $this->actingAs($review->user)->delete("/reviews/{$review->id}")->assertSessionHas('success');
        $this->assertModelMissing($review);
    }

    public function test_other_users_cannot_edit_or_delete_a_review(): void
    {
        $review = Review::factory()->create(['rating' => 4]);
        $other = User::factory()->create();

        $this->actingAs($other)->patch("/reviews/{$review->id}", ['rating' => 10, 'body' => self::BODY])->assertForbidden();
        $this->actingAs($other)->delete("/reviews/{$review->id}")->assertForbidden();

        $this->assertSame(4, $review->fresh()->rating);
    }

    public function test_admins_can_delete_but_not_edit_others_reviews(): void
    {
        $review = Review::factory()->create(['rating' => 4]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get("/games/{$review->game->slug}")->assertSee("Delete {$review->user->name}", false);

        $this->actingAs($admin)->patch("/reviews/{$review->id}", ['rating' => 10, 'body' => self::BODY])->assertForbidden();
        $this->actingAs($admin)->delete("/reviews/{$review->id}")->assertSessionHas('success');

        $this->assertModelMissing($review);
    }

    public function test_regular_users_do_not_see_delete_on_others_reviews(): void
    {
        $review = Review::factory()->create();

        $this->actingAs(User::factory()->create())->get("/games/{$review->game->slug}")
            ->assertDontSee("Delete {$review->user->name}", false);
    }
}
