<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Writing, editing and deleting reviews from the game page.
 * Errors go in the "review" bag, so they show under the review form.
 */
class ReviewController extends Controller
{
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
