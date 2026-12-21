<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Admin review moderation.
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
        // Middleware already checks admin; the policy states the rule.
        $this->authorize('delete', $review);

        $review->delete();

        return back()->with('success', "Review by {$review->user->name} on \"{$review->game->title}\" deleted.");
    }
}
