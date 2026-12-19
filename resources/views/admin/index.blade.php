@extends('layouts.app')

@section('title', 'Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header title="Admin">
        Manage the catalog and moderate reviews.
        <x-slot:actions>
            <a href="{{ route('admin.games.create') }}" class="btn btn-primary"><x-icon name="plus" size="18" />Add game</a>
        </x-slot:actions>
    </x-page-header>

    @php
        $sections = [
            ['games', 'Games', 'gamepad', $stats['games'], 'Add, edit and delete games and their covers.'],
            ['genres', 'Genres', 'tag', $stats['genres'], 'Rename, add or remove genres.'],
            ['platforms', 'Platforms', 'monitor', $stats['platforms'], 'Rename, add or remove platforms.'],
            ['reviews', 'Reviews', 'message', $stats['reviews'], 'Remove spam or abusive reviews.'],
        ];
    @endphp

    <ul class="gt-admin-cards">
        @foreach ($sections as [$key, $label, $icon, $count, $text])
            <li class="gt-admin-card">
                <span class="gt-admin-card__icon"><x-icon :name="$icon" /></span>
                <span class="gt-admin-card__count gt-num">{{ $count }}</span>
                <h2 class="gt-admin-card__title">
                    <a href="{{ route("admin.{$key}.index") }}" class="gt-admin-card__link">{{ $label }}</a>
                </h2>
                <p class="gt-admin-card__text">{{ $text }}</p>
                <x-icon name="arrow-right" size="18" class="gt-admin-card__arrow" />
            </li>
        @endforeach
    </ul>

    <div class="gt-admin-split">
        <section class="gt-panel" aria-labelledby="latest-title">
            <div class="gt-panel__head">
                <h2 id="latest-title" class="gt-panel__title">Latest reviews</h2>
                <a href="{{ route('admin.reviews.index') }}" class="gt-more-link">Moderate<x-icon name="arrow-right" size="16" /></a>
            </div>
            @if ($recentReviews->isEmpty())
                <p class="gt-panel__body gt-subtle mb-0">No reviews yet.</p>
            @else
                <ul class="gt-mini-list">
                    @foreach ($recentReviews as $review)
                        <li>
                            <x-cover :game="$review->game" size="sm" decorative sizes="36px" class="gt-mini-list__cover" />
                            <div class="min-w-0">
                                <div class="gt-mini-list__title">{{ $review->game->title }}</div>
                                <div class="gt-mini-list__meta">{{ $review->user->name }} · {{ $review->created_at->diffForHumans() }}</div>
                            </div>
                            <x-score :value="(int) $review->rating" max />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="gt-panel" aria-labelledby="health-title">
            <div class="gt-panel__head">
                <h2 id="health-title" class="gt-panel__title">Catalog health</h2>
            </div>
            <dl class="gt-panel__body gt-health mb-0">
                <div>
                    <dt>Members</dt>
                    <dd class="gt-num">{{ $stats['users'] }}</dd>
                </div>
                <div>
                    <dt>Games without a cover</dt>
                    <dd class="gt-num @if ($stats['missingCovers'] > 0) is-warning @endif">{{ $stats['missingCovers'] }}</dd>
                </div>
                <div>
                    <dt>Reviews per game</dt>
                    <dd class="gt-num">{{ $stats['games'] > 0 ? number_format($stats['reviews'] / $stats['games'], 1) : '0' }}</dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
