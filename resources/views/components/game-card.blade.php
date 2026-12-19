{{--
    A poster card for grids and rows. Expects $game with genres, reviews_count
    and reviews_avg_rating loaded. The title link covers the whole card.
--}}
@props(['game', 'headingLevel' => 3, 'status' => null, 'eager' => false])

<article {{ $attributes->merge(['class' => 'gt-poster']) }}>
    <div class="gt-poster__media">
        <x-cover :game="$game" decorative :eager="$eager"
                 sizes="(min-width: 1200px) 210px, (min-width: 768px) 25vw, (min-width: 576px) 33vw, 50vw" />
        @if ($game->reviews_count > 0)
            <x-score class="gt-poster__badge" :value="round((float) $game->reviews_avg_rating, 1)" solid
                     label="Average rating" />
        @endif
        @if ($status)
            <span class="gt-poster__status"><x-status-badge :status="$status" /></span>
        @endif
    </div>
    <div>
        <h{{ $headingLevel }} class="gt-poster__title">
            <a href="{{ route('games.show', $game) }}" class="gt-poster__link">{{ $game->title }}</a>
        </h{{ $headingLevel }}>
        <p class="gt-poster__meta mb-0">
            <span class="gt-num">{{ $game->release_year }}</span>
            @if ($game->genres->isNotEmpty())
                <span aria-hidden="true"> · </span>{{ $game->genres->pluck('name')->join(', ') }}
            @endif
        </p>
    </div>
</article>
