<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\User;
use App\Models\UserGame;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * The logged-in user's stats. Every chart is returned as plain
 * ['labels' => [...], 'data' => [...]] arrays, which the view hands to
 * Chart.js with @json.
 */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'tiles' => $this->tiles($user),
            'charts' => [
                'status' => $this->gamesPerStatus($user),
                'finished' => $this->finishedPerMonth($user),
                'genres' => $this->topGenres($user),
            ],
            // A shelf of the latest finishes, shown with their covers.
            'recentlyFinished' => $user->userGames()
                ->with('game')
                ->where('status', 'finished')
                ->latest('finished_at')
                ->take(6)
                ->get(),
        ]);
    }

    private function tiles(User $user): array
    {
        $avgRating = $user->reviews()->avg('rating');

        return [
            'games' => $user->userGames()->count(),
            'hours' => (int) $user->userGames()->sum('hours_played'),
            'finished' => $user->userGames()->where('status', 'finished')->count(),
            'avg_rating' => $avgRating === null ? null : round((float) $avgRating, 1),
            'reviews' => $user->reviews()->count(),
        ];
    }

    /**
     * Doughnut: how many games have each status, in a fixed order.
     */
    private function gamesPerStatus(User $user): array
    {
        $counts = $user->userGames()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => array_map('ucfirst', UserGame::STATUSES),
            'data' => array_map(fn ($status) => (int) ($counts[$status] ?? 0), UserGame::STATUSES),
        ];
    }

    /**
     * Bar: games finished in each of the last 12 months, oldest first,
     * including months with zero. Grouped in PHP so it works the same on
     * MySQL and on the SQLite test database.
     */
    private function finishedPerMonth(User $user): array
    {
        $start = now()->startOfMonth()->subMonths(11);

        $perMonth = $user->userGames()
            ->where('status', 'finished')
            ->where('finished_at', '>=', $start->toDateString())
            ->pluck('finished_at')
            ->countBy(fn (Carbon $date) => $date->format('Y-m'));

        $labels = [];
        $data = [];
        for ($month = $start->copy(); $month->lte(now()); $month->addMonth()) {
            $labels[] = $month->format('M Y');
            $data[] = $perMonth[$month->format('Y-m')] ?? 0;
        }

        return compact('labels', 'data');
    }

    /**
     * Horizontal bar: the 5 genres that appear most in the user's backlog.
     */
    private function topGenres(User $user): array
    {
        $genres = Genre::query()
            ->select('genres.name')
            ->selectRaw('COUNT(*) AS total')
            ->join('game_genre', 'game_genre.genre_id', '=', 'genres.id')
            ->join('user_games', 'user_games.game_id', '=', 'game_genre.game_id')
            ->where('user_games.user_id', $user->id)
            ->groupBy('genres.id', 'genres.name')
            ->orderByDesc('total')
            ->orderBy('genres.name')
            ->limit(5)
            ->get();

        return [
            'labels' => $genres->pluck('name')->all(),
            'data' => $genres->pluck('total')->map(fn ($total) => (int) $total)->all(),
        ];
    }
}
