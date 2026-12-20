<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The games ranking: by average score (games with at least
 * Game::MIN_REVIEWS_TO_RANK reviews) or by popularity (members).
 */
class TopGamesController extends Controller
{
    public const RANKINGS = [
        'score' => 'By score',
        'popularity' => 'By popularity',
    ];

    public const PER_PAGE = 25;

    public function index(Request $request): View
    {
        $by = $request->query('by');
        $by = is_string($by) && array_key_exists($by, self::RANKINGS) ? $by : 'score';

        $games = Game::query()
            ->with('genres')
            ->when($by === 'score', fn ($query) => $query->rankedByScore(), fn ($query) => $query->rankedByPopularity())
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('games.top', [
            'games' => $games,
            'by' => $by,
            'rankings' => self::RANKINGS,
            // Games left out of the score ranking for having too few reviews.
            'unranked' => $by === 'score' ? Game::count() - $games->total() : 0,
        ]);
    }
}
