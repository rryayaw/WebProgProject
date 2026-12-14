<?php

namespace App\Http\Controllers;

use App\Models\UserGame;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Adding, updating and removing games in the logged-in user's backlog.
 */
class BacklogController extends Controller
{
    /**
     * My backlog: a tab per status (?status=playing) with counts, newest
     * activity first.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = in_array($request->query('status'), UserGame::STATUSES, true) ? $request->query('status') : null;

        // e.g. ['playing' => 3, 'finished' => 5]
        $counts = $user->userGames()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $entries = $user->userGames()
            ->with('game')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('backlog.index', [
            'entries' => $entries,
            'status' => $status,
            'counts' => $counts,
            'total' => $counts->sum(),
            'statuses' => UserGame::STATUSES,
        ]);
    }

    /**
     * Add a game to the backlog, or change its status if it's already
     * there. This is an upsert, so one game never appears twice (the
     * database's unique(user_id, game_id) also guarantees it).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'game_id' => ['required', 'integer', 'exists:games,id'],
            'status' => ['required', Rule::in(UserGame::STATUSES)],
        ]);

        $entry = UserGame::firstOrNew([
            'user_id' => $request->user()->id,
            'game_id' => $data['game_id'],
        ]);
        $isNew = ! $entry->exists;

        $entry->status = $data['status'];
        $entry->save();

        $message = $isNew
            ? "Added to your backlog as \"{$entry->status}\"."
            : "Backlog status changed to \"{$entry->status}\".";

        return back()->with('success', $message);
    }

    public function update(Request $request, UserGame $entry): RedirectResponse
    {
        $this->authorize('update', $entry);

        // A bag per entry, so on the backlog page an error shows on the
        // row that caused it rather than on every row.
        $data = $request->validateWithBag("entry{$entry->id}", [
            'status' => ['sometimes', Rule::in(UserGame::STATUSES)],
            'hours_played' => ['sometimes', 'integer', 'min:0', 'max:100000'],
        ]);

        $entry->update($data);

        return back()->with('success', 'Backlog entry updated.');
    }

    public function destroy(UserGame $entry): RedirectResponse
    {
        $this->authorize('delete', $entry);

        $entry->delete();

        return back()->with('success', "Removed \"{$entry->game->title}\" from your backlog.");
    }
}
