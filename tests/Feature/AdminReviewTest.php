<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_users_cannot_moderate(): void
    {
        $review = Review::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/reviews')->assertForbidden();
        $this->actingAs($user)->delete("/admin/reviews/{$review->id}")->assertForbidden();

        $this->assertModelExists($review);
    }

    public function test_admin_sees_all_reviews_and_can_search(): void
    {
        Review::factory()->create(['body' => 'Buy cheap gold at spam dot com right now']);
        Review::factory()->create(['body' => 'A genuinely lovely puzzle game.']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/reviews')
            ->assertOk()
            ->assertSee('spam dot com')
            ->assertSee('lovely puzzle');

        $this->actingAs($admin)->get('/admin/reviews?q=spam')
            ->assertSee('spam dot com')
            ->assertDontSee('lovely puzzle');
    }

    public function test_admin_can_delete_any_review(): void
    {
        $review = Review::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->from('/admin/reviews')
            ->delete("/admin/reviews/{$review->id}")
            ->assertRedirect('/admin/reviews')
            ->assertSessionHas('success');

        $this->assertModelMissing($review);
    }
}
