@extends('layouts.app')

@section('title', 'Games · '.config('app.name'))

@php
    $activeGenre = $genres->firstWhere('id', $filters['genre']);
    $activePlatform = $platforms->firstWhere('id', $filters['platform']);
    $hasFilters = $filters['q'] !== '' || $activeGenre || $activePlatform;
    // This page's query without defaults, so links stay short.
    $current = array_filter(
        [...$filters, 'sort' => $filters['sort'] === 'newest' ? null : $filters['sort'], 'view' => $view === 'grid' ? null : $view],
        fn ($value) => $value !== null && $value !== '',
    );
    // Link to this page with one filter removed (and back to page 1).
    $without = fn (string $key) => route('games.index', array_diff_key($current, [$key => true]));
@endphp

@section('content')
    <x-page-header title="Games" />

    <form method="GET" action="{{ route('games.index') }}" class="gt-filters" data-autosubmit role="search" aria-label="Filter games">
        <div class="gt-filters__search">
            <div class="gt-search gt-search--lg">
                <x-icon name="search" size="20" class="gt-search__icon" />
                <label for="q" class="visually-hidden">Search by title</label>
                <input id="q" type="search" name="q" value="{{ $filters['q'] }}" class="gt-search__input"
                       placeholder="Search by title" autocomplete="off" data-search-primary>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </div>

        <div class="gt-filters__row">
            <div class="gt-filters__field">
                <label for="genre" class="visually-hidden">Genre</label>
                <select id="genre" name="genre" class="form-select @if ($activeGenre) is-set @endif">
                    <option value="">All genres</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" @selected($filters['genre'] === $genre->id)>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="gt-filters__field">
                <label for="platform" class="visually-hidden">Platform</label>
                <select id="platform" name="platform" class="form-select @if ($activePlatform) is-set @endif">
                    <option value="">All platforms</option>
                    @foreach ($platforms as $platform)
                        <option value="{{ $platform->id }}" @selected($filters['platform'] === $platform->id)>{{ $platform->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="gt-filters__field gt-filters__sort">
                <label for="sort" class="gt-filters__sort-label"><x-icon name="sort" size="16" />Sort</label>
                <select id="sort" name="sort" class="form-select">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if ($view !== 'grid')
                <input type="hidden" name="view" value="{{ $view }}">
            @endif
            <button type="submit" class="btn btn-secondary" data-js-hidden>Apply</button>
        </div>
    </form>

    <div class="gt-results-bar">
        <p class="gt-results-bar__count mb-0" aria-live="polite">
            <span class="gt-num">{{ $games->total() }} {{ Str::plural('game', $games->total()) }}</span>
            @if ($hasFilters) <span class="gt-subtle">match</span> @endif
        </p>

        @if ($hasFilters)
            <ul class="gt-chip-list" aria-label="Active filters">
                @if ($filters['q'] !== '')
                    <li><a href="{{ $without('q') }}" class="gt-chip gt-chip--active">“{{ $filters['q'] }}”
                        <span class="gt-chip__remove"><x-icon name="x" size="14" /></span><span class="visually-hidden">(remove search)</span></a></li>
                @endif
                @if ($activeGenre)
                    <li><a href="{{ $without('genre') }}" class="gt-chip gt-chip--active">{{ $activeGenre->name }}
                        <span class="gt-chip__remove"><x-icon name="x" size="14" /></span><span class="visually-hidden">(remove genre filter)</span></a></li>
                @endif
                @if ($activePlatform)
                    <li><a href="{{ $without('platform') }}" class="gt-chip gt-chip--active">{{ $activePlatform->name }}
                        <span class="gt-chip__remove"><x-icon name="x" size="14" /></span><span class="visually-hidden">(remove platform filter)</span></a></li>
                @endif
                <li><a href="{{ route('games.index', array_intersect_key($current, ['view' => true, 'sort' => true])) }}" class="gt-chip">Clear all</a></li>
            </ul>
        @endif

        <nav class="gt-viewswitch" aria-label="Layout">
            @foreach (['grid' => 'Posters', 'list' => 'List'] as $value => $label)
                <a href="{{ route('games.index', array_filter([...$current, 'view' => $value === 'grid' ? null : $value, 'page' => null])) }}"
                   class="gt-viewswitch__btn @if ($view === $value) is-active @endif" @if ($view === $value) aria-current="page" @endif>
                    <x-icon :name="$value" size="16" />{{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    @if ($games->isEmpty())
        <x-empty-state icon="search" title="No games match your filters.">
            Try a shorter title, or remove a genre or platform filter.
            <x-slot:actions>
                <a href="{{ route('games.index') }}" class="btn btn-secondary">Show all games</a>
            </x-slot:actions>
        </x-empty-state>
    @else
        @if ($view === 'list')
            <x-game-table :games="$games" caption="Games"
                          :sorted-by="['top_rated' => 'score', 'popular' => 'members'][$filters['sort']] ?? null" />
        @else
            <ul class="gt-poster-grid">
                @foreach ($games as $game)
                    <li><x-game-card :game="$game" heading-level="2" :eager="$loop->index < 6" /></li>
                @endforeach
            </ul>
        @endif

        {{ $games->links() }}
    @endif
@endsection
