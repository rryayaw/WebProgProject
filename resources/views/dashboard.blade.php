@extends('layouts.app')

@section('title', 'Dashboard · '.config('app.name'))

@section('content')
    <h1 class="h3 mb-1">Your gaming stats</h1>
    <p class="text-muted mb-4">Based on your backlog and reviews.</p>

    @if ($tiles['games'] === 0)
        <div class="text-center text-muted py-5">
            <p class="fs-5 mb-2">Your dashboard fills up once you add games to your backlog.</p>
            <a href="{{ route('games.index') }}" class="btn btn-primary">Browse games</a>
        </div>
    @else
        <div class="row g-3 mb-4">
            @foreach ([
                ['Games in backlog', $tiles['games'], null],
                ['Hours played', number_format($tiles['hours']), null],
                ['Games finished', $tiles['finished'], null],
                ['Average rating given', $tiles['avg_rating'] === null ? '–' : $tiles['avg_rating'].'/10',
                    $tiles['reviews'].' '.Str::plural('review', $tiles['reviews'])],
            ] as [$label, $value, $note])
                <div class="col-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="text-muted small">{{ $label }}</div>
                            <div class="fs-2 fw-bold">{{ $value }}</div>
                            @if ($note)
                                <div class="text-muted small">{{ $note }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="h6">Games per status</h2>
                        <div style="height: 280px"><canvas id="status-chart" aria-label="Games per status" role="img"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="h6">Finished per month <span class="text-muted fw-normal">(last 12 months)</span></h2>
                        <div style="height: 280px"><canvas id="finished-chart" aria-label="Games finished per month" role="img"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="h6">Top 5 genres in your backlog</h2>
                        <div style="height: 240px"><canvas id="genres-chart" aria-label="Top genres" role="img"></canvas></div>
                    </div>
                </div>
            </div>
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
