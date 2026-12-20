{{--
    One review: author, date, score and body. Used on game pages, the home
    feed and admin moderation.
    - $showGame adds the game's cover and title (feeds outside a game page).
    - $label replaces the author line (e.g. "Your review").
    - $excerpt cuts the body to that many characters (no "read more").
    Slots: $actions (top right), default slot (below the body).
--}}
@props(['review', 'showGame' => false, 'highlight' => false, 'label' => null, 'excerpt' => null, 'headingLevel' => 3])

@php
    $edited = $review->updated_at->gt($review->created_at->copy()->addMinute());
@endphp

<article {{ $attributes->merge(['class' => 'gt-review'.($highlight ? ' gt-review--mine' : '').($showGame ? ' gt-review--with-game' : '')]) }}>
    @if ($showGame)
        <a href="{{ route('games.show', $review->game) }}" class="gt-review__cover" tabindex="-1" aria-hidden="true">
            <x-cover :game="$review->game" size="sm" decorative sizes="64px" />
        </a>
    @endif

    <div class="gt-review__main">
        <header class="gt-review__head">
            @unless ($showGame)
                <x-avatar :name="$review->user->name" />
            @endunless
            <div class="gt-review__who">
                @if ($showGame)
                    <h{{ $headingLevel }} class="gt-review__game">
                        <a href="{{ route('games.show', $review->game) }}#reviews" class="gt-link-quiet">{{ $review->game->title }}</a>
                    </h{{ $headingLevel }}>
                @endif
                <p class="gt-review__byline">
                    @if ($showGame)
                        <x-avatar :name="$review->user->name" size="xs" />
                    @endif
                    <span class="gt-review__author">{{ $label ?? $review->user->name }}</span>
                    <span class="gt-review__date">
                        <time datetime="{{ $review->created_at->toIso8601String() }}" title="{{ $review->created_at->format('j M Y, H:i') }}">{{ $review->created_at->diffForHumans() }}</time>@if ($edited) · edited @endif
                    </span>
                </p>
            </div>
            <x-score :value="(int) $review->rating" max class="gt-review__score" />
            @isset($actions)
                <div class="gt-review__actions">{{ $actions }}</div>
            @endisset
        </header>

        @if ($excerpt)
            <p class="gt-review__body">{{ Str::limit($review->body, $excerpt) }}</p>
        @else
            <p class="gt-review__body" data-clamp>{{ $review->body }}</p>
        @endif

        {{ $slot }}
    </div>
</article>
