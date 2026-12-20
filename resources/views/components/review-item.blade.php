{{--
    A review in a feed (home, all reviews): small cover, game, score, author,
    date and the text. $excerpt cuts the text to that many characters;
    without it the full text is clamped to a few lines with "Read more".
    Expects user and game loaded.
--}}
@props(['review', 'excerpt' => null, 'headingLevel' => 3])

<article {{ $attributes->merge(['class' => 'gt-ritem']) }}>
    <a href="{{ route('games.show', $review->game) }}" class="gt-ritem__cover" tabindex="-1" aria-hidden="true">
        <x-cover :game="$review->game" size="sm" decorative sizes="44px" />
    </a>
    <div class="gt-ritem__main">
        <header class="gt-ritem__head">
            <h{{ $headingLevel }} class="gt-ritem__game">
                <a href="{{ route('games.show', $review->game) }}#reviews">{{ $review->game->title }}</a>
            </h{{ $headingLevel }}>
            <x-score :value="(int) $review->rating" max class="gt-ritem__score" />
        </header>
        <p class="gt-ritem__byline">
            <x-avatar :name="$review->user->name" size="xs" />
            <span class="gt-ritem__author">{{ $review->user->name }}</span>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $review->created_at->toIso8601String() }}" title="{{ $review->created_at->format('j M Y, H:i') }}">{{ $review->created_at->diffForHumans() }}</time>
        </p>
        @if ($excerpt)
            <p class="gt-ritem__body">{{ Str::limit($review->body, $excerpt) }}</p>
        @else
            <p class="gt-ritem__body" data-clamp>{{ $review->body }}</p>
        @endif
    </div>
</article>
