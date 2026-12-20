@extends('layouts.app')

@php
    $user = auth()->user();
    $minReviews = \App\Models\Game::MIN_REVIEWS_TO_RANK;
@endphp

@section('content')
    <h1 class="visually-hidden">{{ config('app.name') }}</h1>

    @guest
        {{-- The only line for guests: what an account is for, and how to get one. --}}
        <div class="gt-guestbar">
            <form method="GET" action="{{ route('games.index') }}" role="search" class="gt-guestbar__search d-md-none">
                <div class="gt-search">
                    <x-icon name="search" size="18" class="gt-search__icon" />
                    <label for="home-search" class="visually-hidden">Search games</label>
                    <input id="home-search" type="search" name="q" class="gt-search__input" placeholder="Search games" autocomplete="off">
                </div>
            </form>
            <p class="gt-guestbar__text">Log in to keep a backlog and review games.</p>
            <div class="gt-guestbar__actions">
                <a href="{{ route('login') }}" class="btn btn-sm btn-secondary">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Create an account</a>
            </div>
        </div>
    @endguest

    <div class="gt-hub">
        <div class="gt-hub__main">
            @auth
                <section class="gt-hub__section gt-hub__section--me gt-me" aria-labelledby="me-title">
                    <div class="gt-hub-head">
                        <h2 id="me-title">{{ $playing->isNotEmpty() ? 'Continue playing' : 'Your backlog' }}</h2>
                        <div class="gt-me__links">
                            <a href="{{ route('backlog.index') }}" class="gt-more-link">My backlog</a>
                            <a href="{{ route('dashboard') }}" class="gt-more-link">My stats</a>
                        </div>
                    </div>

                    <ul class="gt-me__counts" aria-label="Your backlog by status">
                        @foreach ($myCounts as $status => $count)
                            <li>
                                <a href="{{ route('backlog.index', ['status' => $status]) }}" class="gt-me__count gt-s-{{ $status }}">
                                    <span class="gt-me__dot" aria-hidden="true"></span>{{ ucfirst($status) }}
                                    <span class="gt-num gt-me__n">{{ $count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    @if ($playing->isNotEmpty())
                        <ul class="gt-me__playing">
                            @foreach ($playing as $entry)
                                <li class="gt-me__game">
                                    <x-cover :game="$entry->game" size="sm" decorative sizes="40px" class="gt-me__cover" />
                                    <div class="min-w-0">
                                        <a href="{{ route('games.show', $entry->game) }}" class="gt-me__title">{{ $entry->game->title }}</a>
                                        <span class="gt-me__meta gt-num">{{ $entry->hours_played }} h played</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @elseif ($myCounts->sum() === 0)
                        <p class="gt-me__empty">Nothing logged yet. Open any game and pick a status to add it.</p>
                    @else
                        <p class="gt-me__empty">You're not playing anything right now.</p>
                    @endif
                </section>
            @endauth

            <section class="gt-hub__section gt-hub__section--new" aria-labelledby="new-title">
                <div class="gt-hub-head">
                    <h2 id="new-title">New releases</h2>
                    <a href="{{ route('games.index') }}" class="gt-more-link">All games<x-icon name="arrow-right" size="16" /></a>
                </div>
                @if ($newReleases->isEmpty())
                    <x-empty-state icon="gamepad" title="No games in the catalog yet." compact>
                        Games show up here once an admin adds them.
                    </x-empty-state>
                @else
                    <ul class="gt-row gt-row--dense">
                        @foreach ($newReleases as $game)
                            <li><x-game-card :game="$game" :eager="$loop->index < 6" /></li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="gt-hub__section gt-hub__section--reviews" aria-labelledby="reviews-title">
                <div class="gt-hub-head">
                    <h2 id="reviews-title">Latest reviews</h2>
                    <a href="{{ route('reviews.index') }}" class="gt-more-link">All reviews<x-icon name="arrow-right" size="16" /></a>
                </div>
                @if ($latestReviews->isEmpty())
                    <x-empty-state icon="message" title="No reviews yet." compact>
                        Open a game you've played and score it.
                    </x-empty-state>
                @else
                    <div class="gt-rfeed gt-rfeed--home">
                        @foreach ($latestReviews as $review)
                            <x-review-item :review="$review" :excerpt="160" />
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="gt-hub__side">
            <section class="gt-hub__section gt-hub__section--top gt-side-list" aria-labelledby="top-title">
                <div class="gt-hub-head">
                    <h2 id="top-title">Top rated</h2>
                    <a href="{{ route('top') }}" class="gt-more-link">Full ranking<x-icon name="arrow-right" size="16" /></a>
                </div>
                @if ($topRated->isEmpty())
                    <p class="gt-side-list__empty">A game needs {{ $minReviews }} reviews to be ranked. None has that many yet.</p>
                @else
                    <ol class="gt-grows">
                        @foreach ($topRated as $game)
                            <x-game-row :game="$game" :rank="$loop->iteration">
                                <x-slot:meta><span class="gt-num">{{ $game->release_year }}</span> · <span class="gt-num">{{ $game->reviews_count }}</span> {{ Str::plural('review', $game->reviews_count) }}</x-slot:meta>
                                <x-score :value="round((float) $game->reviews_avg_rating, 1)" label="Average score" />
                            </x-game-row>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section class="gt-hub__section gt-hub__section--trending gt-side-list" aria-labelledby="trending-title">
                <div class="gt-hub-head">
                    <h2 id="trending-title">Trending this month</h2>
                </div>
                @if ($trending->isEmpty())
                    <p class="gt-side-list__empty">No games in the catalog yet.</p>
                @else
                    <ol class="gt-grows">
                        @foreach ($trending as $game)
                            <x-game-row :game="$game" :rank="$loop->iteration">
                                <x-slot:meta><span class="gt-num">{{ $game->recent_backlog_count }}</span> {{ Str::plural('add', $game->recent_backlog_count) }} in 30 days</x-slot:meta>
                                @if ($game->reviews_count > 0)
                                    <x-score :value="round((float) $game->reviews_avg_rating, 1)" label="Average score" />
                                @endif
                            </x-game-row>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section class="gt-hub__section gt-hub__section--popular gt-side-list" aria-labelledby="popular-title">
                <div class="gt-hub-head">
                    <h2 id="popular-title">Most tracked</h2>
                    <a href="{{ route('top', ['by' => 'popularity']) }}" class="gt-more-link">Ranking<x-icon name="arrow-right" size="16" /></a>
                </div>
                @if ($mostTracked->isNotEmpty())
                    <ol class="gt-grows">
                        @foreach ($mostTracked as $game)
                            <x-game-row :game="$game" :rank="$loop->iteration">
                                <x-slot:meta><span class="gt-num">{{ $game->release_year }}</span></x-slot:meta>
                                <span class="gt-grow__count"><span class="gt-num">{{ $game->members_count }}</span> {{ Str::plural('member', $game->members_count) }}</span>
                            </x-game-row>
                        @endforeach
                    </ol>
                @endif
            </section>

            @if ($recentlyAdded->isNotEmpty())
                <section class="gt-hub__section gt-hub__section--added gt-side-list" aria-labelledby="added-title">
                    <div class="gt-hub-head">
                        <h2 id="added-title">Recently added</h2>
                        <a href="{{ route('games.index', ['sort' => 'added']) }}" class="gt-more-link">More<x-icon name="arrow-right" size="16" /></a>
                    </div>
                    <ul class="gt-grows">
                        @foreach ($recentlyAdded as $game)
                            <x-game-row :game="$game">
                                <x-slot:meta><span class="gt-num">{{ $game->release_year }}</span> · added <time datetime="{{ $game->created_at?->toDateString() }}">{{ $game->created_at?->format('j M') }}</time></x-slot:meta>
                            </x-game-row>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
@endsection
