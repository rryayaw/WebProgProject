{{-- Admin section tabs, shown at the top of every admin page. --}}
@php
    $adminTabs = [
        ['Overview', 'admin.index', 'admin.index', 'grid'],
        ['Games', 'admin.games.index', 'admin.games.*', 'gamepad'],
        ['Genres', 'admin.genres.index', 'admin.genres.*', 'tag'],
        ['Platforms', 'admin.platforms.index', 'admin.platforms.*', 'monitor'],
        ['Reviews', 'admin.reviews.index', 'admin.reviews.*', 'message'],
    ];
@endphp
<nav class="gt-admin-nav" aria-label="Admin sections">
    <span class="gt-admin-nav__badge"><x-icon name="shield" size="16" />Admin</span>
    <ul class="gt-tabs mb-0">
        @foreach ($adminTabs as [$label, $route, $pattern, $icon])
            @php($active = request()->routeIs($pattern))
            <li>
                <a href="{{ route($route) }}" class="gt-tab @if ($active) is-active @endif" @if ($active) aria-current="page" @endif>
                    <x-icon :name="$icon" size="16" />{{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
