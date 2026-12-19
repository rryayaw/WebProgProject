{{--
    A game's cover at 2:3, lazy-loaded, or a typographic placeholder made
    from the title when there is none. $decorative hides the alt text when the
    title is printed right next to the image.
--}}
@props(['game', 'size' => null, 'eager' => false, 'decorative' => false, 'sizes' => null])

<div {{ $attributes->merge(['class' => 'gt-cover'.($size === 'sm' ? ' gt-cover--sm' : '')]) }}>
    @if ($game->cover_url)
        <img src="{{ $game->cover_url }}" alt="{{ $decorative ? '' : 'Cover of '.$game->title }}"
             width="600" height="900" @if ($sizes) sizes="{{ $sizes }}" @endif
             loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
             @if ($eager) fetchpriority="high" @endif>
    @else
        <div class="gt-cover__placeholder" style="--gt-cover-hue: {{ hexdec(substr(md5($game->title), 0, 6)) % 360 }}"
             @unless ($decorative) role="img" aria-label="{{ $game->title }} (no cover art)" @endunless>
            <x-icon name="gamepad" size="22" class="gt-cover__placeholder-mark" />
            <span class="gt-cover__placeholder-title" aria-hidden="true">{{ $game->title }}</span>
        </div>
    @endif
</div>
