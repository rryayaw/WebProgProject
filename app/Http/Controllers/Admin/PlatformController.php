<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlatformController extends Controller
{
    public function index(): View
    {
        return view('admin.terms.index', [
            'items' => Platform::withCount('games')->orderBy('name')->get(),
            'title' => 'Platforms',
            'singular' => 'platform',
            'routePrefix' => 'admin.platforms',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:platforms,name'],
        ]);

        Platform::create($data);

        return redirect()->route('admin.platforms.index')->with('success', "Platform \"{$data['name']}\" added.");
    }

    public function edit(Platform $platform): View
    {
        return view('admin.terms.edit', [
            'item' => $platform,
            'singular' => 'platform',
            'routePrefix' => 'admin.platforms',
        ]);
    }

    public function update(Request $request, Platform $platform): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('platforms')->ignore($platform->id)],
        ]);

        $platform->update($data);

        return redirect()->route('admin.platforms.index')->with('success', 'Platform renamed.');
    }

    public function destroy(Platform $platform): RedirectResponse
    {
        // Pivot rows cascade, so games simply lose this platform.
        $platform->delete();

        return redirect()->route('admin.platforms.index')->with('success', "Platform \"{$platform->name}\" deleted.");
    }
}
