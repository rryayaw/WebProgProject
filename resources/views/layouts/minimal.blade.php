{{--
    A bare layout for server errors (500, 503): no navigation, no auth or
    database calls, so it still renders when the app itself is broken.
--}}
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0d12">
    <title>@yield('title', config('app.name'))</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=barlow-condensed:600,700|inter:400,500,600&display=swap">
    @vite(['resources/css/app.css'])
</head>
<body>
    <header class="gt-header">
        <div class="gt-container">
            <div class="gt-header__bar">
                <a class="gt-brand" href="/">
                    <x-logo />
                    <span class="gt-brand__name">{{ config('app.name') }}</span>
                </a>
            </div>
        </div>
    </header>
    <main id="main" class="gt-main">
        <div class="gt-container gt-page">
            @yield('content')
        </div>
    </main>
</body>
</html>
