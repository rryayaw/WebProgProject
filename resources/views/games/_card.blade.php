{{-- A catalog card. Expects $game with genres, reviews_count and reviews_avg_rating loaded. --}}
<div class="card h-100 shadow-sm border-0">
    @include('games._cover')
    <div class="card-body px-1 py-2">
        <h3 class="h6 card-title mb-1">
            <a href="{{ route('games.show', $game) }}" class="stretched-link text-body text-decoration-none">{{ $game->title }}</a>
        </h3>
        <div class="d-flex justify-content-between align-items-center small text-muted">
            <span>{{ $game->release_year }}</span>
            @if ($game->reviews_count > 0)
                <span class="badge text-bg-primary">{{ number_format($game->reviews_avg_rating, 1) }}</span>
            @else
                <span>No reviews</span>
            @endif
        </div>
        <div class="small text-muted text-truncate">{{ $game->genres->pluck('name')->join(', ') }}</div>
    </div>
</div>
