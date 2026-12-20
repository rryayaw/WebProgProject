<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0d12">
    <meta name="description" content="@yield('description', 'Track the games you play, keep a backlog, rate and review, and see your year in games.')">

    <title>@yield('title', config('app.name'))</title>

    {{-- Lets CSS tell "JS will run" apart from the no-JS fallback. --}}
    <script>document.documentElement.classList.add('js')</script>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=barlow-condensed:600,700|inter:400,500,600,700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <a href="#main" class="gt-skip-link">Skip to content</a>

    @php
        $user = auth()->user();
        // [label, route, active pattern, icon]
        $navItems = [
            ['Games', route('games.index'), 'games.*', 'compass'],
            ['Top', route('top'), 'top', 'trophy'],
            ['Reviews', route('reviews.index'), 'reviews.index', 'message'],
        ];
        if ($user) {
            $navItems[] = ['My backlog', route('backlog.index'), 'backlog.*', 'layers'];
            $navItems[] = ['Stats', route('dashboard'), 'dashboard', 'chart'];
        }
        if ($user?->isAdmin()) {
            $navItems[] = ['Admin', route('admin.index'), 'admin.*', 'shield'];
        }
    @endphp

    <header class="gt-header">
        <div class="gt-container">
            <div class="gt-header__bar">
                <a class="gt-brand" href="{{ route('home') }}" aria-label="{{ config('app.name') }}, home">
                    <x-logo />
                    <span class="gt-brand__name" aria-hidden="true">{{ config('app.name') }}</span>
                </a>

                <nav class="d-none d-lg-block h-100 ms-3" aria-label="Main">
                    <ul class="gt-nav">
                        @foreach ($navItems as [$label, $href, $pattern])
                            @php($active = request()->routeIs($pattern))
                            <li>
                                <a href="{{ $href }}" class="gt-nav__link @if ($active) is-active @endif"
                                   @if ($active) aria-current="page" @endif>{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                {{-- The catalog has its own big search field, so the header one steps aside there. --}}
                @unless (request()->routeIs('games.index'))
                <form method="GET" action="{{ route('games.index') }}" role="search" class="gt-header__search d-none d-md-block">
                    <div class="gt-search">
                        <x-icon name="search" size="18" class="gt-search__icon" />
                        <label for="header-search" class="visually-hidden">Search games</label>
                        <input id="header-search" type="search" name="q" class="gt-search__input"
                               placeholder="Search games" autocomplete="off" data-search-shortcut
                               >
                        <kbd class="gt-search__kbd" aria-hidden="true">/</kbd>
                    </div>
                </form>
                @endunless

                <div class="gt-header__actions ms-auto @unless (request()->routeIs('games.index')) ms-md-0 @endunless">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-ghost d-none d-sm-inline-flex @if (request()->routeIs('login')) active @endif"
                           @if (request()->routeIs('login')) aria-current="page" @endif>Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary d-none d-sm-inline-flex"
                           @if (request()->routeIs('register')) aria-current="page" @endif>Sign up</a>
                    @else
                        <div class="dropdown d-none d-lg-block">
                            <button type="button" class="gt-user-toggle dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-expanded="false" aria-label="Account menu for {{ $user->name }}">
                                <x-avatar :name="$user->name" size="sm" />
                                <span class="text-truncate" style="max-width: 9rem">{{ Str::before($user->name, ' ') ?: $user->name }}</span>
                                <x-icon name="chevron-down" size="16" />
                            </button>
                            <div class="dropdown-menu dropdown-menu-end gt-user-menu">
                                <div class="gt-user-menu__head">
                                    <x-avatar :name="$user->name" />
                                    <div class="min-w-0">
                                        <div class="gt-user-menu__name">{{ $user->name }}</div>
                                        <div class="gt-user-menu__email">{{ $user->email }}</div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item @if (request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}"><x-icon name="chart" size="18" />Stats</a>
                                <a class="dropdown-item @if (request()->routeIs('backlog.*')) active @endif" href="{{ route('backlog.index') }}"><x-icon name="layers" size="18" />My backlog</a>
                                <a class="dropdown-item @if (request()->routeIs('profile.*')) active @endif" href="{{ route('profile.edit') }}"><x-icon name="user" size="18" />Profile</a>
                                @if ($user->isAdmin())
                                    <a class="dropdown-item @if (request()->routeIs('admin.*')) active @endif" href="{{ route('admin.index') }}"><x-icon name="shield" size="18" />Admin</a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><x-icon name="log-out" size="18" />Log out</button>
                                </form>
                            </div>
                        </div>
                    @endguest

                    <button class="gt-menu-btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav"
                            aria-controls="mobileNav" aria-expanded="false" aria-label="Menu">
                        <x-icon name="menu" size="24" class="gt-icon-open" />
                        <x-icon name="x" size="24" class="gt-icon-close" />
                    </button>
                </div>
            </div>
        </div>

        {{-- Small screens: search, navigation and account in one panel. --}}
        <div id="mobileNav" class="collapse gt-mobile-nav d-lg-none">
            <nav class="gt-container gt-mobile-nav__inner" aria-label="Main (mobile)">
                <form method="GET" action="{{ route('games.index') }}" role="search" class="mb-2 d-md-none">
                    <div class="gt-search">
                        <x-icon name="search" size="18" class="gt-search__icon" />
                        <label for="mobile-search" class="visually-hidden">Search games</label>
                        <input id="mobile-search" type="search" name="q" class="gt-search__input" placeholder="Search games" autocomplete="off">
                    </div>
                </form>

                <a href="{{ route('home') }}" class="gt-mobile-nav__link @if (request()->routeIs('home')) is-active @endif"
                   @if (request()->routeIs('home')) aria-current="page" @endif><x-icon name="home" />Home</a>
                @foreach ($navItems as [$label, $href, $pattern, $icon])
                    @php($active = request()->routeIs($pattern))
                    <a href="{{ $href }}" class="gt-mobile-nav__link @if ($active) is-active @endif"
                       @if ($active) aria-current="page" @endif><x-icon :name="$icon" />{{ $label }}</a>
                @endforeach

                <div class="gt-mobile-nav__divider"></div>

                @guest
                    <div class="d-grid gap-2" style="grid-template-columns: 1fr 1fr">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
                    </div>
                @else
                    <div class="d-flex align-items-center gap-3 px-3 py-2">
                        <x-avatar :name="$user->name" />
                        <div class="min-w-0">
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="gt-subtle small text-truncate">{{ $user->email }}</div>
                        </div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="gt-mobile-nav__link @if (request()->routeIs('profile.*')) is-active @endif"><x-icon name="user" />Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="gt-mobile-nav__link"><x-icon name="log-out" />Log out</button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <main id="main" class="gt-main" tabindex="-1">
        @yield('hero')

        @hasSection('content')
            <div class="gt-container gt-page">
                @yield('content')
            </div>
        @endif
    </main>

    <footer class="gt-footer">
        <div class="gt-container">
            <div class="gt-footer__grid">
                <div>
                    <a class="gt-brand mb-3" href="{{ route('home') }}">
                        <x-logo size="24" />
                        <span class="gt-brand__name">{{ config('app.name') }}</span>
                    </a>
                    <p class="mb-0" style="max-width: 34ch">Log what you play, finish what you start, and remember what you thought of it.</p>
                </div>
                <div>
                    <h2 class="gt-footer__title">Browse</h2>
                    <ul class="gt-footer__links">
                        <li><a href="{{ route('games.index') }}">All games</a></li>
                        <li><a href="{{ route('games.index', ['sort' => 'top_rated']) }}">Top rated</a></li>
                        <li><a href="{{ route('games.index', ['sort' => 'title']) }}">A to Z</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="gt-footer__title">Account</h2>
                    <ul class="gt-footer__links">
                        @auth
                            <li><a href="{{ route('backlog.index') }}">Backlog</a></li>
                            <li><a href="{{ route('dashboard') }}">Stats</a></li>
                            <li><a href="{{ route('profile.edit') }}">Profile</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Log in</a></li>
                            <li><a href="{{ route('register') }}">Sign up</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="gt-footer__base">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. A university web-programming project.</span>
                <span>Cover art belongs to its publishers.</span>
            </div>
        </div>
    </footer>

    {{-- Flash messages. With JS they can be closed and fade out after a few seconds. --}}
    <div class="gt-toasts" role="status" aria-live="polite">
        @if (session('success'))
            <div class="gt-toast" data-toast>
                <span class="gt-toast__icon"><x-icon name="check" size="14" stroke="2.5" /></span>
                <span class="gt-toast__text">{{ session('success') }}</span>
                <button type="button" class="gt-toast__close" data-toast-close aria-label="Dismiss">
                    <x-icon name="x" size="16" />
                </button>
            </div>
        @endif
    </div>

    @stack('scripts')
</body>
</html>
