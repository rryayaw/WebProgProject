<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($q = $request->query('q')) ? trim($q) : '';

        $games = Game::query()
            ->with('genres')
            ->withCount('reviews')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.games.index', compact('games', 'search'));
    }

    public function create(): View
    {
        return view('admin.games.create', $this->formOptions() + ['game' => new Game]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $game = new Game($data);
        $game->slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['title']);

        if ($request->hasFile('cover')) {
            $game->cover_image = $request->file('cover')->store('covers', 'public');
        }

        $game->save();
        $game->genres()->sync($data['genres'] ?? []);
        $game->platforms()->sync($data['platforms'] ?? []);

        return redirect()->route('admin.games.index')->with('success', "\"{$game->title}\" added to the catalog.");
    }

    public function edit(Game $game): View
    {
        $game->load('genres', 'platforms');

        return view('admin.games.edit', $this->formOptions() + ['game' => $game]);
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $data = $this->validated($request, $game);

        $game->fill($data);
        $game->slug = $this->uniqueSlug(($data['slug'] ?? '') ?: $data['title'], $game->id);

        if ($request->hasFile('cover')) {
            $this->deleteUploadedCover($game);
            $game->cover_image = $request->file('cover')->store('covers', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteUploadedCover($game);
            $game->cover_image = null;
        }

        $game->save();
        $game->genres()->sync($data['genres'] ?? []);
        $game->platforms()->sync($data['platforms'] ?? []);

        return redirect()->route('admin.games.index')->with('success', "\"{$game->title}\" updated.");
    }

    public function destroy(Game $game): RedirectResponse
    {
        // Pivots, backlog entries and reviews are removed by the
        // database's ON DELETE CASCADE.
        $this->deleteUploadedCover($game);
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', "\"{$game->title}\" deleted.");
    }

    private function validated(Request $request, ?Game $game = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'alpha_dash', 'max:255', Rule::unique('games', 'slug')->ignore($game?->id)],
            'description' => ['required', 'string', 'max:5000'],
            'about' => ['nullable', 'string', 'max:10000'],
            'developer' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'release_year' => ['required', 'integer', 'between:1970,'.(date('Y') + 1)],
            'cover' => ['nullable', 'image', 'max:2048'], // KB, so 2 MB
            'genres' => ['array'],
            'genres.*' => ['integer', 'exists:genres,id'],
            'platforms' => ['array'],
            'platforms.*' => ['integer', 'exists:platforms,id'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'genres' => Genre::orderBy('name')->get(),
            'platforms' => Platform::orderBy('name')->get(),
        ];
    }

    /**
     * Turn the text into a slug and add -2, -3, ... until no other game uses it.
     */
    private function uniqueSlug(string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'game';
        $slug = $base;

        $taken = fn (string $slug) => Game::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();

        for ($i = 2; $taken($slug); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    /**
     * Delete the game's cover file if it was uploaded. Seeded covers in
     * public/images are part of the repo, so they are never deleted.
     */
    private function deleteUploadedCover(Game $game): void
    {
        if ($game->cover_image && ! str_starts_with($game->cover_image, 'images/')) {
            Storage::disk('public')->delete($game->cover_image);
        }
    }
}
