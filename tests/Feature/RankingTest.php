<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Review;
use App\Models\UserGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The ranking rules behind Top rated, Most tracked and the game page's
 * "Ranked #N" and "Popularity #N".
 */
class RankingTest extends TestCase
{
    use RefreshDatabase;

    private function gameWithRatings(string $title, array $ratings): Game
    {
        $game = Game::factory()->create(['title' => $title]);

        foreach ($ratings as $rating) {
            Review::factory()->create(['game_id' => $game->id, 'rating' => $rating]);
        }

        return $game;
    }

    private function gameWithMembers(string $title, int $members): Game
    {
        $game = Game::factory()->create(['title' => $title]);
        UserGame::factory()->count($members)->create(['game_id' => $game->id]);

        return $game;
    }

    public function test_score_ranking_needs_the_minimum_number_of_reviews(): void
    {
        $this->assertSame(2, Game::MIN_REVIEWS_TO_RANK);

        $lone = $this->gameWithRatings('One Perfect Score', [10]);
        $this->gameWithRatings('Two Good Scores', [8, 9]);
        $this->gameWithRatings('Unreviewed', []);

        $this->assertSame(['Two Good Scores'], Game::rankedByScore()->pluck('title')->all());
        $this->assertNull($lone->scoreRank());
    }

    public function test_score_ranking_orders_by_average_then_review_count_then_title(): void
    {
        $this->gameWithRatings('Bravo', [8, 8]);          // 8.0 from 2
        $this->gameWithRatings('Alpha', [8, 8]);          // 8.0 from 2, wins on title
        $this->gameWithRatings('Busy', [8, 8, 8]);        // 8.0 from 3, wins on review count
        $this->gameWithRatings('Best', [10, 9]);          // 9.5
        $this->gameWithRatings('Weak', [3, 4, 5]);        // 4.0

        $ranked = Game::rankedByScore()->get();

        $this->assertSame(['Best', 'Busy', 'Alpha', 'Bravo', 'Weak'], $ranked->pluck('title')->all());
        $this->assertEquals(9.5, $ranked->first()->reviews_avg_rating);
        $this->assertSame(2, $ranked->first()->reviews_count);
    }

    public function test_score_rank_of_one_game_matches_its_position_in_the_list(): void
    {
        $games = [
            $this->gameWithRatings('Bravo', [8, 8]),
            $this->gameWithRatings('Alpha', [8, 8]),
            $this->gameWithRatings('Busy', [8, 8, 8]),
            $this->gameWithRatings('Best', [10, 9]),
        ];

        $expected = Game::rankedByScore()->pluck('id')->flip()->map(fn ($index) => $index + 1);

        foreach ($games as $game) {
            $this->assertSame($expected[$game->id], $game->scoreRank(), $game->title);
        }
        $this->assertSame(1, $games[3]->scoreRank());
        $this->assertSame(4, $games[0]->scoreRank());
    }

    public function test_popularity_counts_every_status_and_ranks_every_game(): void
    {
        $quiet = $this->gameWithMembers('Quiet', 0);
        $mid = $this->gameWithMembers('Mid', 2);
        $big = Game::factory()->create(['title' => 'Big']);
        foreach (UserGame::STATUSES as $status) {
            UserGame::factory()->status($status)->create(['game_id' => $big->id]);
        }

        $ranked = Game::rankedByPopularity()->get();

        $this->assertSame(['Big', 'Mid', 'Quiet'], $ranked->pluck('title')->all());
        $this->assertSame([4, 2, 0], $ranked->pluck('members_count')->all());
        $this->assertSame(1, $big->popularityRank());
        $this->assertSame(2, $mid->popularityRank());
        $this->assertSame(3, $quiet->popularityRank());
    }

    public function test_popularity_ties_go_to_more_reviews_then_title(): void
    {
        $this->gameWithMembers('Zeta', 2);
        $this->gameWithMembers('Alpha', 2);
        $reviewed = $this->gameWithMembers('Omega', 2);
        Review::factory()->create(['game_id' => $reviewed->id]);

        $this->assertSame(['Omega', 'Alpha', 'Zeta'], Game::rankedByPopularity()->pluck('title')->all());
        $this->assertSame(1, $reviewed->popularityRank());
    }

    public function test_member_stats_per_status_and_average_hours_of_those_who_logged_hours(): void
    {
        $game = Game::factory()->create();
        UserGame::factory()->status('finished')->create(['game_id' => $game->id, 'hours_played' => 40]);
        UserGame::factory()->status('finished')->create(['game_id' => $game->id, 'hours_played' => 21]);
        UserGame::factory()->status('playing')->create(['game_id' => $game->id, 'hours_played' => 5]);
        // Wishlist entries have no hours: they count as members, not in the average.
        UserGame::factory()->status('wishlist')->count(2)->create(['game_id' => $game->id]);
        UserGame::factory()->status('finished')->create(['hours_played' => 999]); // another game

        $stats = $game->memberStats();

        $this->assertSame(['wishlist' => 2, 'playing' => 1, 'finished' => 2, 'dropped' => 0], $stats['statuses']);
        $this->assertSame(5, $stats['members']);
        $this->assertSame(22.0, $stats['avg_hours']);
        $this->assertSame(3, $stats['hours_logged_by']);
    }

    public function test_member_stats_without_members(): void
    {
        $stats = Game::factory()->create()->memberStats();

        $this->assertSame(0, $stats['members']);
        $this->assertNull($stats['avg_hours']);
        $this->assertSame(['wishlist' => 0, 'playing' => 0, 'finished' => 0, 'dropped' => 0], $stats['statuses']);
    }
}
