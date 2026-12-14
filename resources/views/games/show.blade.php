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

            @auth
                <div class="card shadow-sm mt-4" style="max-width: 32rem">
                    <div class="card-body">
                        <h2 class="h6 mb-3">Your backlog</h2>

                        <form method="POST" action="{{ route('backlog.store') }}" class="d-flex gap-2">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->id }}">
                            <label for="status" class="visually-hidden">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $entry?->status ?? 'wishlist') === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary text-nowrap">
                                {{ $entry ? 'Update' : 'Add to backlog' }}
                            </button>
                        </form>
                        @error('status')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @if ($entry)
                            <div class="d-flex justify-content-between align-items-center mt-3 small text-muted">
                                <span>
                                    {{ $entry->hours_played }} {{ Str::plural('hour', $entry->hours_played) }} played
                                    @if ($entry->finished_at)
                                        · finished {{ $entry->finished_at->format('j M Y') }}
                                    @endif
                                </span>
                                <form method="POST" action="{{ route('backlog.destroy', $entry) }}"
                                      onsubmit="return confirm('Remove this game from your backlog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm text-danger p-0">Remove</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-light border mt-4" style="max-width: 32rem">
                    <a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a>
                    to add this game to your backlog and review it.
                </div>
            @endauth
        </div>
    </div>

    <section id="reviews" class="mt-5" style="max-width: 48rem">
        <h2 class="h4 mb-3">Reviews <span class="text-muted fs-6">({{ $game->reviews_count }})</span></h2>

        @auth
            @if ($myReview)
                <div class="card border-primary shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge text-bg-primary me-1">{{ $myReview->rating }}/10</span>
                                <strong>Your review</strong>
                                <span class="small text-muted">· {{ $myReview->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="collapse" data-bs-target="#edit-review"
                                        aria-expanded="{{ $errors->review->any() ? 'true' : 'false' }}" aria-controls="edit-review">Edit</button>
                                <form method="POST" action="{{ route('reviews.destroy', $myReview) }}"
                                      onsubmit="return confirm('Delete your review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                        <p class="card-text mt-2 mb-0" style="white-space: pre-line">{{ $myReview->body }}</p>

                        {{-- Opens automatically when the last edit failed validation. --}}
                        <div id="edit-review" class="collapse @if ($errors->review->any()) show @endif">
                            <hr>
                            @include('games._review_form', [
                                'action' => route('reviews.update', $myReview),
                                'method' => 'PATCH',
                                'review' => $myReview,
                                'submit' => 'Save changes',
                            ])
                        </div>
                    </div>
                </div>
            @else
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h3 class="h6 mb-3">Write a review</h3>
                        @include('games._review_form', [
                            'action' => route('reviews.store', $game),
                            'method' => 'POST',
                            'review' => null,
                            'submit' => 'Post review',
                        ])
                    </div>
                </div>
            @endif
        @endauth

        @forelse ($otherReviews as $review)
            @include('games._review')
        @empty
            @unless ($myReview)
                <p class="text-muted">No reviews yet. @auth Be the first to write one! @endauth</p>
            @endunless
        @endforelse
    </section>
@endsection
