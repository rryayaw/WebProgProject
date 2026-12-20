<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use App\Models\UserGame;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public game pages, visible to guests and logged-in users.
 */
class GameController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest releases',
        'top_rated' => 'Top rated',
        'popular' => 'Most members',
        'added' => 'Recently added',
        'title' => 'Title (A–Z)',
    ];

    /** Catalog layouts: poster grid (default) or a compact list. */
    public const VIEWS = ['grid', 'list'];

    /**
     * The catalog: search by title, filter by genre and platform, sort,
     * 12 games per page as posters or 25 as a list (?view=list). Filters stay in the URL, so pages can be shared
     * and pagination keeps them (withQueryString).
     */
    public function index(Request $request): View
    {
        // Read a query value as text. Tampered input like ?q[]=x becomes ''.
        $text = fn (string $key) => is_string($value = $request->query($key)) ? trim($value) : '';

        // Unknown sort values fall back to "newest".
        $sort = $text('sort');
        $view = in_array($text('view'), self::VIEWS, true) ? $text('view') : 'grid';

        $filters = [
            'q' => $text('q'),
            'genre' => $request->integer('genre') ?: null,
            'platform' => $request->integer('platform') ?: null,
            'sort' => array_key_exists($sort, self::SORTS) ? $sort : 'newest',
        ];

        $games = Game::query()
            ->with('genres')
            ->withStats()
            ->when($filters['q'] !== '', fn ($query) => $query->where('title', 'like', '%'.$filters['q'].'%'))
            ->when($filters['genre'], fn ($query, $id) => $query->whereHas('genres', fn ($q) => $q->whereKey($id)))
            ->when($filters['platform'], fn ($query, $id) => $query->whereHas('platforms', fn ($q) => $q->whereKey($id)))
            ->tap(fn ($query) => match ($filters['sort']) {
                // Games without reviews go last.
                'top_rated' => $query->orderByRaw('reviews_avg_rating IS NULL')->orderByDesc('reviews_avg_rating'),
                'title' => $query->orderBy('title'),
                'popular' => $query->orderByDesc('members_count'),
                'added' => $query->latest()->orderByDesc('id'),
                default => $query->orderByDesc('release_year'),
            })
            ->orderBy('title')
            ->paginate($view === 'list' ? 25 : 12)
            ->withQueryString();

        return view('games.index', [
            'games' => $games,
            'filters' => $filters,
            'view' => $view,
            'genres' => Genre::orderBy('name')->get(),
            'platforms' => Platform::orderBy('name')->get(),
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Request $request, Game $game): View
    {
        $game->load('genres', 'platforms')
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        $user = $request->user();

        if (! $user) {
            // After logging in from this page, come back to this game.
            redirect()->setIntendedUrl($request->fullUrl());
        }

        $reviews = $game->reviews()->with('user')->latest()->get();

        $scoreRank = $game->scoreRank();

        return view('games.show', [
            'game' => $game,
            'statuses' => UserGame::STATUSES,
            // Rankings and backlog numbers across all users, for the stats block.
            'scoreRank' => $scoreRank,
            'scoreRankPage' => $scoreRank ? (int) ceil($scoreRank / TopGamesController::PER_PAGE) : null,
            'popularityRank' => $popularityRank = $game->popularityRank(),
            'popularityRankPage' => (int) ceil($popularityRank / TopGamesController::PER_PAGE),
            'members' => $game->memberStats(),
            // The user's backlog entry for this game, or null.
            'entry' => $user?->userGames()->where('game_id', $game->id)->first(),
            // The user's own review is shown separately, above everyone else's.
            'myReview' => $user ? $reviews->firstWhere('user_id', $user->id) : null,
            'otherReviews' => $user ? $reviews->where('user_id', '!=', $user->id) : $reviews,
        ]);
    }
}
