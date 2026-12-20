@extends('layouts.app')

@section('title', 'Reviews · '.config('app.name'))

@section('content')
    <x-page-header title="Reviews" />

    <nav class="gt-score-filter" aria-labelledby="score-filter-label">
        <span id="score-filter-label" class="gt-score-filter__label">Score</span>
        <ul class="gt-chip-list">
            <li>
                <a href="{{ route('reviews.index') }}" class="gt-chip @if (! $min) gt-chip--active @endif"
                   @if (! $min) aria-current="page" @endif>All <span class="gt-num gt-chip__n">{{ $counts['all'] }}<span class="visually-hidden"> reviews</span></span></a>
            </li>
            @foreach ($filters as $score => $label)
                <li>
                    <a href="{{ route('reviews.index', ['min' => $score]) }}" class="gt-chip @if ($min === $score) gt-chip--active @endif"
                       @if ($min === $score) aria-current="page" @endif>{{ $label }} <span class="gt-num gt-chip__n">{{ $counts[$score] }}<span class="visually-hidden"> reviews</span></span></a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if ($reviews->isEmpty())
        <x-empty-state icon="message" :title="$min ? 'No reviews scored '.$filters[$min].' yet.' : 'No reviews yet.'">
            @if ($min)
                Try a lower score, or show all reviews.
            @else
                Open a game you've played and score it.
            @endif
            <x-slot:actions>
                <a href="{{ $min ? route('reviews.index') : route('games.index') }}" class="btn btn-secondary">{{ $min ? 'Show all reviews' : 'Browse games' }}</a>
            </x-slot:actions>
        </x-empty-state>
    @else
        <div class="gt-rfeed gt-rfeed--page">
            @foreach ($reviews as $review)
                <x-review-item :review="$review" heading-level="2" />
            @endforeach
        </div>

        {{ $reviews->links() }}
    @endif
@endsection
