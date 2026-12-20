@extends('layouts.app')

@section('title', $game->title.' · '.config('app.name'))
@section('description', Str::limit($game->description, 155))

@php
    $average = $game->reviews_count > 0 ? round((float) $game->reviews_avg_rating, 1) : null;
    $allReviews = $otherReviews->concat($myReview ? [$myReview] : []);
    // How many reviews gave each score, 1..10, for the histogram.
    $distribution = collect(range(1, 10))->mapWithKeys(fn ($score) => [$score => $allReviews->where('rating', $score)->count()]);
    $tallest = max(1, $distribution->max());
    $statusIcons = ['wishlist' => 'bookmark', 'playing' => 'play', 'finished' => 'trophy', 'dropped' => 'x-circle'];
@endphp

@section('hero')
    <section class="gt-game-hero" aria-labelledby="game-title">
        {{-- The cover, blurred and darkened, as a backdrop. --}}
        <div class="gt-game-hero__backdrop" aria-hidden="true"
             @unless ($game->cover_url) style="--gt-cover-hue: {{ hexdec(substr(md5($game->title), 0, 6)) % 360 }}" @endunless>
            @if ($game->cover_url)
                <img src="{{ $game->cover_url }}" alt="" decoding="async">
            @endif
        </div>

        <div class="gt-container gt-game-hero__inner">
            <nav aria-label="Breadcrumb" class="gt-crumbs">
                <ol>
                    <li><a href="{{ route('games.index') }}">Games</a></li>
                    <li aria-current="page">{{ $game->title }}</li>
                </ol>
            </nav>

            <div class="gt-game-hero__grid">
                <div class="gt-game-hero__cover">
                    <x-cover :game="$game" eager sizes="(min-width: 992px) 300px, 140px" />
                </div>

                <div class="gt-game-hero__head">
                    <h1 id="game-title" class="gt-game-hero__title">{{ $game->title }}</h1>

                    <dl class="gt-facts">
                        <div>
                            <dt>Released</dt>
                            <dd class="gt-num">{{ $game->release_year }}</dd>
                        </div>
                        @if ($game->genres->isNotEmpty())
                            <div>
                                <dt>{{ Str::plural('Genre', $game->genres->count()) }}</dt>
                                <dd>
                                    @foreach ($game->genres as $genre)
                                        <a href="{{ route('games.index', ['genre' => $genre->id]) }}">{{ $genre->name }}</a>@unless ($loop->last)<span aria-hidden="true">,</span> @endunless
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                        @if ($game->platforms->isNotEmpty())
                            <div>
                                <dt>{{ Str::plural('Platform', $game->platforms->count()) }}</dt>
                                <dd>
                                    @foreach ($game->platforms as $platform)
                                        <a href="{{ route('games.index', ['platform' => $platform->id]) }}">{{ $platform->name }}</a>@unless ($loop->last)<span aria-hidden="true">,</span> @endunless
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- The numbers people look for first. --}}
                <div class="gt-game-hero__stats">
                    <dl class="gt-gstats">
                        <div class="gt-gstat gt-gstat--score">
                            <dt>Score</dt>
                            <dd>
                                @if ($average !== null)
                                    <span class="gt-gstat__value" aria-hidden="true">{{ number_format($average, 1) }}</span>
                                    <span class="visually-hidden">{{ number_format($average, 1) }}/10</span>
                                    <a href="#reviews" class="gt-gstat__sub">from {{ $game->reviews_count }} {{ Str::plural('review', $game->reviews_count) }}</a>
                                @else
                                    <span class="gt-gstat__value is-empty" aria-hidden="true">–</span>
                                    <span class="gt-gstat__sub">No reviews yet</span>
                                @endif
                            </dd>
                        </div>
                        <div class="gt-gstat">
                            <dt>Ranked</dt>
                            <dd>
                                @if ($scoreRank)
                                    <a href="{{ route('top', ['page' => $scoreRankPage > 1 ? $scoreRankPage : null]) }}#rank-{{ $scoreRank }}" class="gt-gstat__value gt-num">#{{ $scoreRank }}</a>
                                    <span class="gt-gstat__sub">by score</span>
                                @else
                                    <span class="gt-gstat__value is-empty" aria-hidden="true">–</span>
                                    <span class="gt-gstat__sub">Needs {{ \App\Models\Game::MIN_REVIEWS_TO_RANK }} reviews</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <p class="gt-gbacklogs">
                        <x-icon name="layers" size="16" />
                        @if ($game->backlogs_count > 0)
                            <span>In <span class="gt-num">{{ $game->backlogs_count }}</span> {{ Str::plural('backlog', $game->backlogs_count) }}</span>
                        @else
                            <span>Not in anyone's backlog yet</span>
                        @endif
                    </p>
                </div>

                <div class="gt-game-hero__body">
                    <p class="gt-game-hero__desc">{{ $game->description }}</p>

                    @auth
                        <section class="gt-log" aria-labelledby="log-title">
                            <div class="gt-log__head">
                                <h2 id="log-title" class="gt-log__title">{{ $entry ? 'Your backlog' : 'Add to your backlog' }}</h2>
                                @if ($entry)
                                    <form method="POST" action="{{ route('backlog.destroy', $entry) }}"
                                          onsubmit="return confirm('Remove this game from your backlog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger-ghost"><x-icon name="trash" size="16" />Remove</button>
                                    </form>
                                @endif
                            </div>

                            {{-- One tap logs the game: each segment submits its own status. --}}
                            <form method="POST" action="{{ route('backlog.store') }}">
                                @csrf
                                <input type="hidden" name="game_id" value="{{ $game->id }}">
                                <div class="gt-switch" role="group" aria-labelledby="log-title">
                                    @foreach ($statuses as $status)
                                        @php($isCurrent = $entry?->status === $status)
                                        <button type="submit" name="status" value="{{ $status }}" aria-pressed="{{ $isCurrent ? 'true' : 'false' }}"
                                                class="gt-switch__btn gt-s-{{ $status }}">
                                            <x-icon :name="$isCurrent ? 'check' : $statusIcons[$status]" size="18" />{{ ucfirst($status) }}
                                        </button>
                                    @endforeach
                                </div>
                            </form>
                            @error('status')
                                <div class="gt-error" role="alert">{{ $message }}</div>
                            @enderror

                            @if ($entry)
                                @php($bag = $errors->getBag("entry{$entry->id}"))
                                <div class="gt-log__meta">
                                    <span><x-icon name="clock" size="16" /><span class="gt-num">{{ $entry->hours_played }} {{ Str::plural('hour', $entry->hours_played) }} played</span></span>
                                    @if ($entry->finished_at)
                                        <span><x-icon name="trophy" size="16" />Finished <time datetime="{{ $entry->finished_at->toDateString() }}">{{ $entry->finished_at->format('j M Y') }}</time></span>
                                    @endif
                                    @if ($myReview)
                                        <span><x-icon name="star" size="16" />You scored it <span class="gt-num">{{ $myReview->rating }}/10</span></span>
                                    @endif
                                </div>

                                <details class="gt-log__hours" @if ($bag->any()) open @endif>
                                    <summary>Update hours played</summary>
                                    <form method="POST" action="{{ route('backlog.update', $entry) }}" class="gt-log__hours-form" novalidate>
                                        @csrf
                                        @method('PATCH')
                                        <label for="hours_played" class="visually-hidden">Hours played</label>
                                        <div class="gt-input-unit">
                                            <input id="hours_played" type="number" name="hours_played" min="0" max="100000" inputmode="numeric"
                                                   value="{{ $bag->any() ? old('hours_played') : $entry->hours_played }}"
                                                   class="form-control form-control-sm @if ($bag->has('hours_played')) is-invalid @endif"
                                                   @if ($bag->has('hours_played')) aria-describedby="hours-error" @endif>
                                            <span class="gt-input-unit__suffix">hours</span>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-secondary">Save</button>
                                    </form>
                                    @if ($bag->any())
                                        <div id="hours-error" class="gt-error">{{ $bag->first() }}</div>
                                    @endif
                                </details>
                            @else
                                <p class="gt-log__hint">Pick a status to add it. You can change it any time.</p>
                            @endif
                        </section>
                    @else
                        <div class="gt-log gt-log--guest">
                            <span class="gt-log__guest-icon"><x-icon name="layers" size="22" /></span>
                            <p class="mb-0">
                                <a href="{{ route('login') }}" class="gt-link">Log in</a> or <a href="{{ route('register') }}" class="gt-link">sign up</a>
                                to add this game to your backlog and review it.
                            </p>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection

@section('content')
    <div class="gt-game-layout @if ($game->reviews_count === 0) gt-game-layout--solo @endif">
        @if ($game->reviews_count > 0)
            <aside class="gt-game-aside" aria-label="Score distribution">
                <section class="gt-panel">
                    <div class="gt-panel__body">
                        <h2 class="gt-aside-title">Score distribution</h2>
                        <ol class="gt-histogram" aria-label="Number of reviews per score">
                            @foreach ($distribution as $score => $count)
                                <li class="gt-histogram__col">
                                    <span class="gt-histogram__n gt-num" aria-hidden="true">{{ $count ?: '' }}</span>
                                    <span class="gt-histogram__bar @if ($count) has-value @endif" style="--gt-h: {{ round($count / $tallest * 100) }}%"></span>
                                    <span class="gt-histogram__label" aria-hidden="true">{{ $score }}</span>
                                    <span class="visually-hidden">Score {{ $score }}: {{ $count }} {{ Str::plural('review', $count) }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </section>
            </aside>
        @endif

        <section id="reviews" class="gt-game-reviews" aria-labelledby="reviews-title">
            <div class="gt-section-head">
                <h2 id="reviews-title">Reviews <span class="gt-count">{{ $game->reviews_count }}</span></h2>
                @if ($game->reviews_count > 1)
                    <span class="gt-subtle small">Newest first</span>
                @endif
            </div>

            @auth
                @if ($myReview)
                    <x-review :review="$myReview" highlight label="Your review" class="mb-4">
                        <x-slot:actions>
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="collapse" data-bs-target="#edit-review"
                                    aria-expanded="{{ $errors->review->any() ? 'true' : 'false' }}" aria-controls="edit-review">
                                <x-icon name="pencil" size="16" />Edit
                            </button>
                            <form method="POST" action="{{ route('reviews.destroy', $myReview) }}"
                                  onsubmit="return confirm('Delete your review? This can\'t be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger-ghost btn-icon" aria-label="Delete your review">
                                    <x-icon name="trash" size="16" />
                                </button>
                            </form>
                        </x-slot:actions>

                        {{-- Opens automatically when the last edit failed validation. --}}
                        <div id="edit-review" class="collapse @if ($errors->review->any()) show @endif">
                            <div class="gt-review__edit">
                                @include('games._review_form', [
                                    'action' => route('reviews.update', $myReview),
                                    'method' => 'PATCH',
                                    'review' => $myReview,
                                    'submit' => 'Save changes',
                                    'idPrefix' => 'edit',
                                ])
                            </div>
                        </div>
                    </x-review>
                @else
                    <section class="gt-panel gt-write mb-4" aria-labelledby="write-title">
                        <div class="gt-panel__body gt-panel__body--roomy">
                            <h3 id="write-title" class="gt-write__title">Write a review</h3>
                            @include('games._review_form', [
                                'action' => route('reviews.store', $game),
                                'method' => 'POST',
                                'review' => null,
                                'submit' => 'Post review',
                                'idPrefix' => 'new',
                            ])
                        </div>
                    </section>
                @endif
            @endauth

            @if ($otherReviews->isNotEmpty())
                <div class="gt-review-list">
                    @foreach ($otherReviews as $review)
                        <x-review :review="$review">
                            @if (auth()->id() !== $review->user_id)
                                @can('delete', $review)
                                    <x-slot:actions>
                                        {{-- Only admins reach this: moderating someone else's review. --}}
                                        <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                                              onsubmit="return confirm(@js("Delete {$review->user->name}'s review?"))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger-ghost">
                                                <x-icon name="shield" size="16" />Remove
                                            </button>
                                        </form>
                                    </x-slot:actions>
                                @endcan
                            @endif
                        </x-review>
                    @endforeach
                </div>
            @elseif (! $myReview)
                <x-empty-state icon="message" title="No reviews yet." compact>
                    @auth
                        Be the first to say what you thought of {{ $game->title }}.
                    @else
                        Nobody has reviewed {{ $game->title }} yet. Log in to be the first.
                    @endauth
                </x-empty-state>
            @endif
        </section>
    </div>

    @if ($recommended->isNotEmpty())
        {{-- Same genres, best rated first. The arrows page through the row; it also scrolls by swipe or trackpad. --}}
        <section class="gt-game-section" aria-labelledby="recs-title" data-carousel>
            <div class="gt-section-head">
                <div>
                    <h2 id="recs-title">You might also like</h2>
                    <p class="gt-subtle small mb-0">Games in {{ $game->genres->pluck('name')->join(', ', ' or ') }}, highest rated first</p>
                </div>
                <div class="gt-carousel__nav">
                    <button type="button" class="btn btn-sm btn-secondary btn-icon" data-carousel-prev aria-controls="recs-list" aria-label="Previous games">
                        <x-icon name="chevron-left" size="18" />
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary btn-icon" data-carousel-next aria-controls="recs-list" aria-label="Next games">
                        <x-icon name="chevron-right" size="18" />
                    </button>
                </div>
            </div>
            <ul id="recs-list" class="gt-carousel" data-carousel-track>
                @foreach ($recommended as $other)
                    <li><x-game-card :game="$other" /></li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Reference details, laid out as label / value rows. --}}
    <section class="gt-game-section" aria-labelledby="info-title">
        <div class="gt-section-head">
            <h2 id="info-title">Game info</h2>
        </div>
        <div class="gt-panel">
            <div class="gt-panel__body gt-panel__body--roomy">
                <dl class="gt-info">
                    <div class="gt-info__synopsis">
                        <dt>Synopsis</dt>
                        <dd>{{ $game->description }}</dd>
                    </div>
                    <div>
                        <dt>Release year</dt>
                        <dd class="gt-num">{{ $game->release_year }}</dd>
                    </div>
                    @if ($game->genres->isNotEmpty())
                        <div>
                            <dt>{{ Str::plural('Genre', $game->genres->count()) }}</dt>
                            <dd>
                                @foreach ($game->genres as $genre)
                                    <a href="{{ route('games.index', ['genre' => $genre->id]) }}">{{ $genre->name }}</a>@unless ($loop->last)<span aria-hidden="true">,</span> @endunless
                                @endforeach
                            </dd>
                        </div>
                    @endif
                    @if ($game->platforms->isNotEmpty())
                        <div>
                            <dt>{{ Str::plural('Platform', $game->platforms->count()) }}</dt>
                            <dd>
                                @foreach ($game->platforms as $platform)
                                    <a href="{{ route('games.index', ['platform' => $platform->id]) }}">{{ $platform->name }}</a>@unless ($loop->last)<span aria-hidden="true">,</span> @endunless
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </section>
@endsection
