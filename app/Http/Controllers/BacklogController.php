<?php

namespace App\Http\Controllers;

use App\Models\UserGame;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BacklogController extends Controller
{
    // Backlog tabs by status, newest activity first.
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

    // Upsert: one entry per game (also unique in the DB).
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

        // One error bag per entry, so errors show on their own row.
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
