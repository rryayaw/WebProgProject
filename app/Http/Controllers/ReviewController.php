<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * The public list of all reviews, and writing, editing and deleting reviews
 * from the game page. Form errors go in the "review" bag, so they show under
 * the review form.
 */
class ReviewController extends Controller
{
    /** Score filters for the reviews list: minimum score => label. */
    public const MIN_SCORES = [9 => '9+', 8 => '8+', 7 => '7+', 5 => '5+'];

    /**
     * Every review, newest first, 20 per page, optionally only those scored
     * at least ?min= (one of MIN_SCORES; anything else shows all).
     */
    public function index(Request $request): View
    {
        $min = $request->integer('min');
        $min = array_key_exists($min, self::MIN_SCORES) ? $min : null;

        $reviews = Review::query()
            ->with(['user', 'game'])
            ->when($min, fn ($query, $min) => $query->where('rating', '>=', $min))
            ->latest()
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // How many reviews each filter would show, in one query.
        $counts = Review::query()->toBase()
            ->selectRaw('COUNT(*) AS total')
            ->tap(function ($query) {
                foreach (array_keys(self::MIN_SCORES) as $score) {
                    $query->selectRaw("SUM(CASE WHEN rating >= {$score} THEN 1 ELSE 0 END) AS min_{$score}");
                }
            })
            ->first();

        return view('reviews.index', [
            'reviews' => $reviews,
            'min' => $min,
            'filters' => self::MIN_SCORES,
            'counts' => collect(self::MIN_SCORES)->keys()
                ->mapWithKeys(fn ($score) => [$score => (int) $counts->{"min_{$score}"}])
                ->put('all', (int) $counts->total),
        ]);
    }

    public function store(Request $request, Game $game): RedirectResponse
    {
        // One review per user per game: checked here so the user gets a
        // friendly message, and enforced by unique(user_id, game_id) in the DB.
        $request->merge(['game_id' => $game->id]);

        $data = $request->validateWithBag('review', [
            'game_id' => [Rule::unique('reviews')->where('user_id', $request->user()->id)],
            ...$this->rules(),
        ], [
            'game_id.unique' => 'You have already reviewed this game. Edit your review instead.',
        ]);

        $request->user()->reviews()->create($data);

        return redirect()->to(route('games.show', $game).'#reviews')->with('success', 'Thanks! Your review is posted.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $this->authorize('update', $review);

        $review->update($request->validateWithBag('review', $this->rules()));

        return redirect()->to(route('games.show', $review->game).'#reviews')->with('success', 'Your review is updated.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        // The author, or an admin moderating.
        $this->authorize('delete', $review);

        $review->delete();

        return redirect()->to(route('games.show', $review->game).'#reviews')->with('success', 'Review deleted.');
    }

    private function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,10'],
            'body' => ['required', 'string', 'min:20', 'max:5000'],
        ];
    }
}
