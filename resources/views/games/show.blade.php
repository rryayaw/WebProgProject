@extends('layouts.app')

@section('title', $game->title.' · '.config('app.name'))

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Games</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $game->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-sm-5 col-md-4 col-lg-3">
            @include('games._cover')
        </div>

        <div class="col">
            <h1 class="h2 mb-1">{{ $game->title }}</h1>
            <p class="text-muted">{{ $game->release_year }}</p>

            <div class="d-flex align-items-center gap-2 mb-3">
                @if ($game->reviews_count > 0)
                    <span class="badge text-bg-primary fs-6">{{ number_format($game->reviews_avg_rating, 1) }}/10</span>
                    <span class="text-muted">from {{ $game->reviews_count }} {{ Str::plural('review', $game->reviews_count) }}</span>
                @else
                    <span class="text-muted">No reviews yet</span>
                @endif
            </div>

            <dl class="row mb-3">
                <dt class="col-sm-3 col-lg-2">Genres</dt>
                <dd class="col-sm-9 col-lg-10">
                    @forelse ($game->genres as $genre)
                        <a href="{{ route('games.index', ['genre' => $genre->id]) }}" class="badge text-bg-light border text-decoration-none">{{ $genre->name }}</a>
                    @empty
                        <span class="text-muted">None</span>
                    @endforelse
                </dd>

                <dt class="col-sm-3 col-lg-2">Platforms</dt>
                <dd class="col-sm-9 col-lg-10">
                    @forelse ($game->platforms as $platform)
                        <a href="{{ route('games.index', ['platform' => $platform->id]) }}" class="badge text-bg-light border text-decoration-none">{{ $platform->name }}</a>
                    @empty
                        <span class="text-muted">None</span>
                    @endforelse
                </dd>
            </dl>

            <p class="lead fs-6" style="white-space: pre-line">{{ $game->description }}</p>
        </div>
    </div>
@endsection
