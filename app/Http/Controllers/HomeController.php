<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Trending = added to the most backlogs in the last 30 days.
        // Ties go to the game with more reviews.
        $trending = Game::query()
            ->with('genres')
            ->withCount([
                'userGames as recent_backlog_count' => fn ($query) => $query->where('created_at', '>=', now()->subDays(30)),
                'reviews',
            ])
            ->withAvg('reviews', 'rating')
            ->orderByDesc('recent_backlog_count')
            ->orderByDesc('reviews_count')
            ->orderBy('title')
            ->take(6)
            ->get();

        $latestReviews = Review::query()
            ->with(['user', 'game'])
            ->latest()
            ->take(6)
            ->get();

        // Logged-in users get a "Continue playing" row: what they're playing now.
        $playing = auth()->user()?->userGames()
            ->with('game.genres')
            ->where('status', 'playing')
            ->latest('updated_at')
            ->take(6)
            ->get() ?? collect();

        return view('home', compact('trending', 'latestReviews', 'playing'));
    }
}
