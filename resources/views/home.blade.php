@extends('layouts.app')

@section('content')
    <div class="p-4 p-md-5 mb-5 rounded-3 text-white bg-dark shadow-sm">
        <h1 class="display-6 fw-bold">Track every game you play.</h1>
        <p class="lead mb-4" style="max-width: 40rem">
            Browse the catalog, keep a backlog of what you're playing and want to play,
            rate and review games, and see your gaming stats at a glance.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('games.index') }}" class="btn btn-primary btn-lg">Browse games</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg">My dashboard</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Create an account</a>
            @endauth
        </div>
    </div>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-baseline mb-3">
            <h2 class="h4 mb-0">Trending this month</h2>
            <a href="{{ route('games.index') }}" class="small">See all games &rarr;</a>
        </div>

        @if ($trending->isEmpty())
            <p class="text-muted">No games in the catalog yet.</p>
        @else
            <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-3">
                @foreach ($trending as $game)
                    <div class="col">
                        <x-game-card :game="$game" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section>
        <h2 class="h4 mb-3">Latest reviews</h2>

        @if ($latestReviews->isEmpty())
            <p class="text-muted">No reviews yet. Pick a game and be the first!</p>
        @else
            <div class="row row-cols-1 row-cols-md-2 g-3">
                @foreach ($latestReviews as $review)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex gap-3">
                                <a href="{{ route('games.show', $review->game) }}" class="flex-shrink-0" style="width: 56px">
                                    @include('games._cover', ['game' => $review->game])
                                </a>
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge text-bg-primary">{{ $review->rating }}/10</span>
                                        <a href="{{ route('games.show', $review->game) }}#reviews" class="fw-semibold text-body text-decoration-none">{{ $review->game->title }}</a>
                                    </div>
                                    <p class="mb-1 mt-2 small">{{ Str::limit($review->body, 160) }}</p>
                                    <div class="small text-muted">{{ $review->user->name }} · {{ $review->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
