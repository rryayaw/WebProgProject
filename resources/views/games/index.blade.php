@extends('layouts.app')

@section('title', 'Games · '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
        <h1 class="h3 mb-0">Games</h1>
        <span class="text-muted small">{{ $games->total() }} {{ Str::plural('game', $games->total()) }}</span>
    </div>

    <form method="GET" action="{{ route('games.index') }}" class="card card-body shadow-sm mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label small mb-1">Search</label>
                <input id="q" type="search" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Game title">
            </div>
            <div class="col-6 col-md-2">
                <label for="genre" class="form-label small mb-1">Genre</label>
                <select id="genre" name="genre" class="form-select">
                    <option value="">All</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" @selected($filters['genre'] === $genre->id)>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="platform" class="form-label small mb-1">Platform</label>
                <select id="platform" name="platform" class="form-select">
                    <option value="">All</option>
                    @foreach ($platforms as $platform)
                        <option value="{{ $platform->id }}" @selected($filters['platform'] === $platform->id)>{{ $platform->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="sort" class="form-label small mb-1">Sort by</label>
                <select id="sort" name="sort" class="form-select">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Apply</button>
                <a href="{{ route('games.index') }}" class="btn btn-outline-secondary" title="Clear filters">Clear</a>
            </div>
        </div>
    </form>

    @if ($games->isEmpty())
        <div class="text-center text-muted py-5">
            <p class="fs-5 mb-2">No games match your filters.</p>
            <a href="{{ route('games.index') }}" class="btn btn-outline-primary">Show all games</a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3 mb-4">
            @foreach ($games as $game)
                <div class="col">
                    @include('games._card')
                </div>
            @endforeach
        </div>

        {{ $games->links() }}
    @endif
@endsection
