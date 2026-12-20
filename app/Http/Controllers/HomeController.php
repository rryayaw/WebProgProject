<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use App\Models\UserGame;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Trending = added to the most backlogs in the last 30 days.
        // Ties go to the game with more reviews.
        $trending = Game::query()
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

        // Newest release year first; ties go to the game added last.
        $newReleases = Game::query()
            ->with('genres')
            ->withStats()
            ->orderByDesc('release_year')
            ->latest()
            ->orderByDesc('id')
            ->take(6)
            ->get();

        // Newest in the catalog, leaving out what New releases already shows.
        $recentlyAdded = Game::query()
            ->whereNotIn('id', $newReleases->modelKeys())
            ->latest()
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $topRated = Game::rankedByScore()->take(10)->get();

        $mostTracked = Game::rankedByPopularity()->take(5)->get();

        $latestReviews = Review::query()
            ->with(['user', 'game'])
            ->latest()
            ->orderByDesc('id')
            ->take(12)
            ->get();

        // Logged-in users: what they're playing now and their backlog counts.
        $user = auth()->user();

        $playing = $user?->userGames()
            ->with('game')
            ->where('status', 'playing')
            ->latest('updated_at')
            ->take(4)
            ->get() ?? collect();

        $myCounts = $user
            ? collect(UserGame::STATUSES)->mapWithKeys(fn ($status) => [$status => 0])
                ->merge($user->userGames()->toBase()->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status')->map(fn ($n) => (int) $n))
            : collect();

        return view('home', compact(
            'trending', 'newReleases', 'recentlyAdded', 'topRated', 'mostTracked', 'latestReviews', 'playing', 'myCounts',
        ));
    }
}
