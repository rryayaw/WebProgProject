@extends('layouts.app')

@section('title', 'Games · Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header title="Games">
        {{ $games->total() }} {{ Str::plural('game', $games->total()) }}@if ($search !== '') matching “{{ $search }}”@endif.
        <x-slot:actions>
            <a href="{{ route('admin.games.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" />Add game</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" action="{{ route('admin.games.index') }}" role="search" class="gt-admin-search">
        <div class="gt-search">
            <x-icon name="search" size="18" class="gt-search__icon" />
            <label for="admin-q" class="visually-hidden">Search by title</label>
            <input id="admin-q" type="search" name="q" value="{{ $search }}" class="gt-search__input" placeholder="Search by title" data-search-primary>
        </div>
        <button type="submit" class="btn btn-secondary">Search</button>
        @if ($search !== '')
            <a href="{{ route('admin.games.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>

    @if ($games->isEmpty())
        @if ($search !== '')
            <x-empty-state icon="search" title="No games match “{{ $search }}”." compact>
                Check the spelling or search for part of the title.
                <x-slot:actions><a href="{{ route('admin.games.index') }}" class="btn btn-secondary">Show all</a></x-slot:actions>
            </x-empty-state>
        @else
            <x-empty-state icon="gamepad" title="The catalog is empty." compact>
                Add the first game and it shows up in the catalog right away.
                <x-slot:actions><a href="{{ route('admin.games.create') }}" class="btn btn-primary">Add the first game</a></x-slot:actions>
            </x-empty-state>
        @endif
    @else
        <div class="gt-panel">
            <table class="gt-table gt-table--stack">
                <thead>
                    <tr>
                        <th scope="col"><span class="visually-hidden">Cover</span></th>
                        <th scope="col">Title</th>
                        <th scope="col" class="is-num">Year</th>
                        <th scope="col">Genres</th>
                        <th scope="col" class="is-num">Reviews</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($games as $game)
                        <tr>
                            <td class="gt-table__lead" style="width: 64px">
                                <x-cover :game="$game" size="sm" decorative sizes="44px" style="width: 44px" />
                            </td>
                            <td>
                                <a href="{{ route('admin.games.edit', $game) }}" class="gt-link-quiet fw-semibold">{{ $game->title }}</a>
                                <div class="gt-subtle small">/games/{{ $game->slug }}</div>
                            </td>
                            <td class="is-num" data-label="Year">{{ $game->release_year }}</td>
                            <td data-label="Genres">
                                @if ($game->genres->isNotEmpty())
                                    <span class="gt-chip-list">
                                        @foreach ($game->genres as $genre)
                                            <span class="gt-chip">{{ $genre->name }}</span>
                                        @endforeach
                                    </span>
                                @else
                                    <span class="gt-subtle">None</span>
                                @endif
                            </td>
                            <td class="is-num" data-label="Reviews">{{ $game->reviews_count }}</td>
                            <td>
                                <div class="gt-table__actions">
                                    <a href="{{ route('games.show', $game) }}" class="btn btn-sm btn-ghost btn-icon" aria-label="View {{ $game->title }}" title="View on site">
                                        <x-icon name="arrow-right" size="16" />
                                    </a>
                                    <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-secondary"><x-icon name="pencil" size="16" />Edit<span class="visually-hidden"> {{ $game->title }}</span></a>
                                    <form method="POST" action="{{ route('admin.games.destroy', $game) }}"
                                          onsubmit="return confirm(@js("Delete \"{$game->title}\"? Its reviews and backlog entries will be deleted too."))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger-ghost btn-icon" aria-label="Delete {{ $game->title }}" title="Delete">
                                            <x-icon name="trash" size="16" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $games->links() }}
    @endif
@endsection
