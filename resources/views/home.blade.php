@extends('layouts.app')

@php
    $user = auth()->user();
    $spotlight = $trending->filter(fn ($game) => $game->cover_url)->take(3)->values();
    $statusNotes = [
        'wishlist' => 'Games you have your eye on.',
        'playing' => 'What is on the screen right now.',
        'finished' => 'Credits rolled. Score it.',
        'dropped' => 'Not for you, and that is fine.',
    ];
@endphp

@section('hero')
    <section class="gt-home-hero" aria-labelledby="home-title">
        @if ($spotlight->isNotEmpty())
            <div class="gt-home-hero__backdrop" aria-hidden="true">
                <img src="{{ $spotlight->first()->cover_url }}" alt="" decoding="async">
            </div>
        @endif

        <div class="gt-container gt-home-hero__inner">
            <div class="gt-home-hero__copy">
                @auth
                    <span class="gt-eyebrow gt-eyebrow--accent">Welcome back, {{ Str::before($user->name, ' ') ?: $user->name }}</span>
                    <h1 id="home-title" class="gt-home-hero__title">Pick up where you left&nbsp;off.</h1>
                    <p class="gt-home-hero__lead">See what's trending, read what people think, and keep your backlog honest.</p>
                    <div class="gt-home-hero__actions">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg"><x-icon name="chart" size="20" />My dashboard</a>
                        <a href="{{ route('games.index') }}" class="btn btn-secondary btn-lg">Browse games</a>
                    </div>
                @else
                    <span class="gt-eyebrow gt-eyebrow--accent">A logbook for players</span>
                    <h1 id="home-title" class="gt-home-hero__title">Every game you play, remembered.</h1>
                    <p class="gt-home-hero__lead">Keep a backlog of what you're playing and what's next, score what you finish, and watch your year in games add up.</p>
                    <div class="gt-home-hero__actions">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create an account</a>
                        <a href="{{ route('games.index') }}" class="btn btn-secondary btn-lg">Browse games<x-icon name="arrow-right" size="18" /></a>
                    </div>
                @endauth
            </div>

            @if ($spotlight->count() === 3)
                <div class="gt-home-hero__fan" aria-hidden="true">
                    @foreach ($spotlight as $game)
                        <a href="{{ route('games.show', $game) }}" class="gt-home-hero__poster gt-home-hero__poster--{{ $loop->iteration }}" tabindex="-1">
                            <x-cover :game="$game" decorative :eager="true" sizes="240px" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@section('content')
    @auth
        @if ($playing->isNotEmpty())
            <section class="gt-section" aria-labelledby="playing-title">
                <div class="gt-section-head">
                    <div>
                        <span class="gt-eyebrow">From your backlog</span>
                        <h2 id="playing-title" class="mt-1">Continue playing</h2>
                    </div>
                    <a href="{{ route('backlog.index', ['status' => 'playing']) }}" class="gt-more-link">All you're playing<x-icon name="arrow-right" size="16" /></a>
                </div>
                <ul class="gt-row">
                    @foreach ($playing as $entry)
                        <li><x-game-card :game="$entry->game" status="playing" /></li>
                    @endforeach
                </ul>
            </section>
        @endif
    @endauth

    <section class="gt-section" aria-labelledby="trending-title">
        <div class="gt-section-head">
            <div>
                <span class="gt-eyebrow"><x-icon name="flame" size="14" />Most added in the last 30 days</span>
                <h2 id="trending-title" class="mt-1">Trending this month</h2>
            </div>
            <a href="{{ route('games.index') }}" class="gt-more-link">See all games<x-icon name="arrow-right" size="16" /></a>
        </div>

        @if ($trending->isEmpty())
            <x-empty-state icon="gamepad" title="No games in the catalog yet." compact>
                Once an admin adds games, the most popular ones show up here.
            </x-empty-state>
        @else
            <ol class="gt-ranked">
                @foreach ($trending as $game)
                    <li class="gt-ranked__item">
                        <span class="gt-ranked__num" aria-hidden="true">{{ $loop->iteration }}</span>
                        <x-game-card :game="$game" class="gt-ranked__card" />
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    @guest
        <section class="gt-section gt-statusband" aria-labelledby="how-title">
            <div class="gt-statusband__intro">
                <h2 id="how-title">One shelf, four states.</h2>
                <p class="gt-subtle mb-0">Log a game with one tap from its page. Move it along as you play.</p>
            </div>
            <ol class="gt-statusband__list">
                @foreach ($statusNotes as $status => $note)
                    <li class="gt-statusband__step gt-s-{{ $status }}">
                        <x-status-badge :status="$status" />
                        <span>{{ $note }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
    @endguest

    <section class="gt-section" aria-labelledby="reviews-title">
        <div class="gt-section-head">
            <div>
                <span class="gt-eyebrow"><x-icon name="message" size="14" />Fresh from the community</span>
                <h2 id="reviews-title" class="mt-1">Latest reviews</h2>
            </div>
        </div>

        @if ($latestReviews->isEmpty())
            <x-empty-state icon="message" title="No reviews yet." compact>
                Pick a game you've played and be the first to score it.
                <x-slot:actions>
                    <a href="{{ route('games.index') }}" class="btn btn-secondary">Find a game</a>
                </x-slot:actions>
            </x-empty-state>
        @else
            <div class="gt-feed">
                @foreach ($latestReviews as $review)
                    <x-review :review="$review" show-game :excerpt="180" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
