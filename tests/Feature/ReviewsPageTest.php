<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_every_review_newest_first_with_links_to_the_game(): void
    {
        $old = Review::factory()->create(['body' => 'Older review text here.', 'created_at' => now()->subDays(3)]);
        $new = Review::factory()->create(['body' => 'Newer review text here.', 'created_at' => now()->subDay()]);

        $this->get('/reviews')
            ->assertOk()
            ->assertSeeInOrder(['Newer review text here.', 'Older review text here.'])
            ->assertSee($new->user->name)
            ->assertSee(route('games.show', $old->game).'#reviews', false);
    }

    public function test_filter_by_minimum_score_with_counts(): void
    {
        Review::factory()->create(['rating' => 9, 'body' => 'A nine out of ten.']);
        Review::factory()->create(['rating' => 8, 'body' => 'An eight out of ten.']);
        Review::factory()->create(['rating' => 4, 'body' => 'A four out of ten.']);

        $response = $this->get('/reviews?min=8')
            ->assertSee('A nine out of ten.')
            ->assertSee('An eight out of ten.')
            ->assertDontSee('A four out of ten.');

        $counts = $response->viewData('counts');
        $this->assertSame(3, $counts['all']);
        $this->assertSame(1, $counts[9]);
        $this->assertSame(2, $counts[8]);
        $this->assertSame(2, $counts[5]);
    }

    public function test_unknown_score_filters_show_everything(): void
    {
        Review::factory()->create(['rating' => 2, 'body' => 'A two out of ten.']);

        $this->get('/reviews?min=3')->assertOk()->assertViewHas('min', null)->assertSee('A two out of ten.');
        $this->get('/reviews?min[]=9')->assertOk()->assertSee('A two out of ten.');
    }

    public function test_empty_states(): void
    {
        $this->get('/reviews')->assertSee('No reviews yet.');

        Review::factory()->create(['rating' => 5]);
        $this->get('/reviews?min=9')->assertSee('No reviews scored 9+ yet.')->assertSee('Show all reviews');
    }

    public function test_twenty_per_page_and_the_filter_survives_pagination(): void
    {
        Review::factory()->count(21)->create(['rating' => 9]);

        $response = $this->get('/reviews?min=9');

        $this->assertCount(20, $response->viewData('reviews')->items());
        $response->assertSee('min=9&amp;page=2', false);
        $this->assertCount(1, $this->get('/reviews?min=9&page=2')->viewData('reviews')->items());
    }

    public function test_the_list_does_not_run_a_query_per_review(): void
    {
        Review::factory()->count(5)->create();

        \DB::enableQueryLog();
        $this->get('/reviews')->assertOk();
        $fewer = count(\DB::getQueryLog());

        Review::factory()->count(10)->create();

        \DB::flushQueryLog();
        $this->get('/reviews')->assertOk();

        $this->assertSame($fewer, count(\DB::getQueryLog()));
    }
}
