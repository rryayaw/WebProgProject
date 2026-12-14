<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Review moderation: admins can read every review and delete bad ones.
 */
class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($q = $request->query('q')) ? trim($q) : '';

        $reviews = Review::query()
            ->with(['user', 'game'])
            ->when($search !== '', fn ($query) => $query->where('body', 'like', "%{$search}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'search'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        // The admin middleware already checks this; the policy states the
        // rule explicitly (author or admin may delete).
        $this->authorize('delete', $review);

        $review->delete();

        return back()->with('success', "Review by {$review->user->name} on \"{$review->game->title}\" deleted.");
    }
}
