<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function index(): View
    {
        return view('admin.terms.index', [
            'items' => Genre::withCount('games')->orderBy('name')->get(),
            'title' => 'Genres',
            'singular' => 'genre',
            'routePrefix' => 'admin.genres',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:genres,name'],
        ]);

        Genre::create($data);

        return redirect()->route('admin.genres.index')->with('success', "Genre \"{$data['name']}\" added.");
    }

    public function edit(Genre $genre): View
    {
        return view('admin.terms.edit', [
            'item' => $genre,
            'singular' => 'genre',
            'routePrefix' => 'admin.genres',
        ]);
    }

    public function update(Request $request, Genre $genre): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('genres')->ignore($genre->id)],
        ]);

        $genre->update($data);

        return redirect()->route('admin.genres.index')->with('success', 'Genre renamed.');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        // Pivot rows cascade, so games simply lose this genre.
        $genre->delete();

        return redirect()->route('admin.genres.index')->with('success', "Genre \"{$genre->name}\" deleted.");
    }
}
