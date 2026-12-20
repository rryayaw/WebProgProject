@extends('layouts.app')

@section('title', 'Stats · '.config('app.name'))

@php
    $user = auth()->user();
    $completion = $tiles['games'] > 0 ? (int) round($tiles['finished'] / $tiles['games'] * 100) : 0;
    $finishedThisYear = array_sum($charts['finished']['data']);
    $statusTotal = max(1, array_sum($charts['status']['data']));
    $statusKeys = array_map('strtolower', $charts['status']['labels']);
@endphp

@section('content')
    @if ($tiles['games'] === 0)
        <x-page-header title="Your stats" />
        <x-empty-state icon="chart" title="Nothing to count yet">
            Your dashboard fills up once you add games to your backlog. Log a few and come back for your numbers.
            <x-slot:actions>
                <a href="{{ route('games.index') }}" class="btn btn-primary">Browse games</a>
            </x-slot:actions>
        </x-empty-state>
    @else
        <x-page-header title="Your stats">
            <x-slot:actions>
                <a href="{{ route('backlog.index') }}" class="btn btn-secondary"><x-icon name="layers" size="18" />My backlog</a>
            </x-slot:actions>
        </x-page-header>

        <ul class="gt-tiles" aria-label="Totals">
            <li class="gt-tile">
                <span class="gt-tile__icon"><x-icon name="layers" /></span>
                <span class="gt-tile__value gt-num">{{ $tiles['games'] }}</span>
                <span class="gt-tile__label">Games in backlog</span>
            </li>
            <li class="gt-tile">
                <span class="gt-tile__icon"><x-icon name="clock" /></span>
                <span class="gt-tile__value gt-num">{{ number_format($tiles['hours']) }}</span>
                <span class="gt-tile__label">Hours played</span>
            </li>
            <li class="gt-tile gt-s-finished">
                <span class="gt-tile__icon"><x-icon name="trophy" /></span>
                <span class="gt-tile__value gt-num">{{ $tiles['finished'] }}</span>
                <span class="gt-tile__label">Games finished</span>
                <span class="gt-tile__note gt-num">{{ $completion }}% of your backlog</span>
            </li>
            <li class="gt-tile">
                <span class="gt-tile__icon"><x-icon name="star" /></span>
                <span class="gt-tile__value gt-num">{{ $tiles['avg_rating'] === null ? '–' : number_format($tiles['avg_rating'], 1) }}@if ($tiles['avg_rating'] !== null)<small>/10</small>@endif</span>
                <span class="gt-tile__label">Average score you give</span>
                <span class="gt-tile__note gt-num">{{ $tiles['reviews'] }} {{ Str::plural('review', $tiles['reviews']) }}</span>
            </li>
        </ul>

        <div class="gt-dash-grid">
            <section class="gt-panel gt-dash-card" aria-labelledby="status-title">
                <div class="gt-panel__body">
                    <h2 id="status-title" class="gt-dash-card__title">By status</h2>
                    <div class="gt-donut">
                        <div class="gt-donut__canvas">
                            <canvas id="status-chart" role="img" aria-label="Doughnut chart of games per status"></canvas>
                            <div class="gt-donut__center" aria-hidden="true">
                                <span class="gt-num">{{ $tiles['games'] }}</span>
                                <small>games</small>
                            </div>
                        </div>
                        <ul class="gt-legend">
                            @foreach ($statusKeys as $i => $key)
                                <li class="gt-legend__item gt-s-{{ $key }}">
                                    <span class="gt-legend__swatch" aria-hidden="true"></span>
                                    <a href="{{ route('backlog.index', ['status' => $key]) }}" class="gt-legend__label">{{ $charts['status']['labels'][$i] }}</a>
                                    <span class="gt-legend__value gt-num">{{ $charts['status']['data'][$i] }}</span>
                                    <span class="gt-legend__pct gt-num">{{ round($charts['status']['data'][$i] / $statusTotal * 100) }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </section>

            <section class="gt-panel gt-dash-card gt-dash-card--wide" aria-labelledby="finished-title">
                <div class="gt-panel__body">
                    <div class="gt-dash-card__head">
                        <h2 id="finished-title" class="gt-dash-card__title">Finished per month</h2>
                        <span class="gt-subtle small">Last 12 months · <span class="gt-num">{{ $finishedThisYear }}</span> finished</span>
                    </div>
                    <div class="gt-chart" style="height: 260px">
                        <canvas id="finished-chart" role="img" aria-label="Bar chart of games finished per month over the last 12 months"></canvas>
                    </div>
                    <table class="visually-hidden">
                        <caption>Games finished per month</caption>
                        <tr><th scope="col">Month</th><th scope="col">Finished</th></tr>
                        @foreach ($charts['finished']['labels'] as $i => $label)
                            <tr><td>{{ $label }}</td><td>{{ $charts['finished']['data'][$i] }}</td></tr>
                        @endforeach
                    </table>
                </div>
            </section>

            <section class="gt-panel gt-dash-card" aria-labelledby="genres-title">
                <div class="gt-panel__body">
                    <h2 id="genres-title" class="gt-dash-card__title">Top genres</h2>
                    @if (count($charts['genres']['labels']) > 0)
                        <div class="gt-chart" style="height: {{ 48 + count($charts['genres']['labels']) * 40 }}px">
                            <canvas id="genres-chart" role="img" aria-label="Bar chart of your top {{ count($charts['genres']['labels']) }} genres"></canvas>
                        </div>
                        <table class="visually-hidden">
                            <caption>Games per genre</caption>
                            <tr><th scope="col">Genre</th><th scope="col">Games</th></tr>
                            @foreach ($charts['genres']['labels'] as $i => $label)
                                <tr><td>{{ $label }}</td><td>{{ $charts['genres']['data'][$i] }}</td></tr>
                            @endforeach
                        </table>
                    @else
                        <p class="gt-subtle mb-0">Your games don't have genres yet.</p>
                    @endif
                </div>
            </section>

            <section class="gt-panel gt-dash-card gt-dash-card--wide" aria-labelledby="recent-title">
                <div class="gt-panel__body">
                    <div class="gt-dash-card__head">
                        <h2 id="recent-title" class="gt-dash-card__title">Recently finished</h2>
                        @if ($recentlyFinished->isNotEmpty())
                            <a href="{{ route('backlog.index', ['status' => 'finished']) }}" class="gt-more-link">All finished<x-icon name="arrow-right" size="16" /></a>
                        @endif
                    </div>
                    @if ($recentlyFinished->isEmpty())
                        <p class="gt-subtle mb-0">Nothing finished yet. Games you mark as finished show up here.</p>
                    @else
                        <ol class="gt-trophies">
                            @foreach ($recentlyFinished as $entry)
                                <li class="gt-trophy">
                                    <a href="{{ route('games.show', $entry->game) }}" class="gt-trophy__link">
                                        <x-cover :game="$entry->game" size="sm" decorative sizes="120px" />
                                        <span class="gt-trophy__title">{{ $entry->game->title }}</span>
                                    </a>
                                    <span class="gt-trophy__date">
                                        <time datetime="{{ $entry->finished_at->toDateString() }}">{{ $entry->finished_at->format('j M Y') }}</time>
                                        · <span class="gt-num">{{ $entry->hours_played }} h</span>
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            </section>
        </div>
    @endif
@endsection

@if ($tiles['games'] > 0)
    @push('scripts')
        <script>
            window.dashboardCharts = @json($charts);
        </script>
        @vite('resources/js/dashboard.js')
    @endpush
@endif
