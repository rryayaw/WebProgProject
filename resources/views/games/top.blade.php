@extends('layouts.app')

@section('title', 'Top games · '.config('app.name'))

@php($minReviews = \App\Models\Game::MIN_REVIEWS_TO_RANK)

@section('content')
    <x-page-header title="Top games" />

    <nav aria-label="Ranking">
        <ul class="gt-tabs">
            @foreach ($rankings as $value => $label)
                <li>
                    <a href="{{ route('top', $value === 'score' ? [] : ['by' => $value]) }}"
                       class="gt-tab @if ($by === $value) is-active @endif"
                       @if ($by === $value) aria-current="page" @endif>{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </nav>

    <p class="gt-rank-note">
        @if ($by === 'score')
            Average score of games with at least {{ $minReviews }} reviews.
            @if ($unranked > 0)
                <span class="gt-num">{{ $unranked }}</span> {{ Str::plural('game', $unranked) }} {{ $unranked === 1 ? 'has' : 'have' }} fewer and {{ $unranked === 1 ? "isn't" : "aren't" }} ranked yet.
            @endif
        @else
            Members are users who have the game in their backlog, with any status.
        @endif
    </p>

    @if ($games->isEmpty())
        <x-empty-state icon="trophy" :title="$by === 'score' ? 'No ranked games yet.' : 'No games in the catalog yet.'">
            @if ($by === 'score')
                A game is ranked once it has {{ $minReviews }} reviews.
            @endif
            <x-slot:actions>
                <a href="{{ route('games.index') }}" class="btn btn-secondary">Browse games</a>
            </x-slot:actions>
        </x-empty-state>
    @else
        <x-game-table :games="$games" :rank-from="$games->firstItem()" :sorted-by="$by === 'score' ? 'score' : 'members'"
                      :caption="'Top games '.Str::lower($rankings[$by])" />

        {{ $games->links() }}
    @endif
@endsection
