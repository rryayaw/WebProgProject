<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_author_can_update_a_review(): void
    {
        $review = Review::factory()->create();

        $this->assertTrue($review->user->can('update', $review));
        $this->assertFalse(User::factory()->create()->can('update', $review));
        $this->assertFalse(User::factory()->admin()->create()->can('update', $review));
    }

    public function test_the_author_and_admins_can_delete_a_review(): void
    {
        $review = Review::factory()->create();

        $this->assertTrue($review->user->can('delete', $review));
        $this->assertTrue(User::factory()->admin()->create()->can('delete', $review));
        $this->assertFalse(User::factory()->create()->can('delete', $review));
    }

    public function test_only_the_owner_can_update_or_delete_a_backlog_entry(): void
    {
        $entry = UserGame::factory()->create();
        $stranger = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->assertTrue($entry->user->can('update', $entry));
        $this->assertTrue($entry->user->can('delete', $entry));

        foreach ([$stranger, $admin] as $other) {
            $this->assertFalse($other->can('update', $entry));
            $this->assertFalse($other->can('delete', $entry));
        }
    }
}
