{{-- A game's cover at 2:3, or a placeholder with its title when it has none. Expects $game. --}}
<div class="ratio rounded overflow-hidden bg-secondary-subtle" style="--bs-aspect-ratio: 150%">
    @if ($game->cover_url)
        <img src="{{ $game->cover_url }}" alt="Cover of {{ $game->title }}" class="object-fit-cover" loading="lazy">
    @else
        <div class="d-flex align-items-center justify-content-center text-center p-3 text-secondary fw-semibold">
            {{ $game->title }}
        </div>
    @endif
</div>
