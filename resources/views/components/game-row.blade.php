{{--
    One compact row in a ranked or recent list: optional rank, small cover,
    title, a meta line and a value on the right (default slot). Renders the
    <li>, so put it inside an <ol> or <ul>. The title link covers the row.
--}}
@props(['game', 'rank' => null])

<li {{ $attributes->merge(['class' => 'gt-grow']) }}>
    @if ($rank !== null)
        <span class="gt-grow__rank gt-num">{{ $rank }}</span>
    @endif
    <x-cover :game="$game" size="sm" decorative sizes="40px" class="gt-grow__cover" />
    <div class="gt-grow__body">
        <a href="{{ route('games.show', $game) }}" class="gt-grow__title">{{ $game->title }}</a>
        @isset($meta)
            <span class="gt-grow__meta">{{ $meta }}</span>
        @endisset
    </div>
    @if ($slot->isNotEmpty())
        <span class="gt-grow__value">{{ $slot }}</span>
    @endif
</li>
