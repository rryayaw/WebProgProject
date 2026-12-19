{{--
    Split layout for log in / sign up: a wall of cover art on the left
    (decorative, static files from public/images/covers), the form on the right.
--}}
@props(['title', 'lead' => null])

@php
    $wall = ['hollow-knight', 'elden-ring', 'celeste', 'hades', 'disco-elysium', 'stardew-valley',
             'the-witcher-3-wild-hunt', 'portal-2', 'persona-5-royal', 'god-of-war', 'tetris-effect', 'ori-and-the-will-of-the-wisps'];
@endphp

<section class="gt-auth">
    <div class="gt-auth__art" aria-hidden="true">
        <div class="gt-auth__wall">
            @foreach ($wall as $cover)
                <img src="{{ asset("images/covers/{$cover}.jpg") }}" alt="" width="600" height="900" loading="lazy" decoding="async">
            @endforeach
        </div>
        <div class="gt-auth__quote">
            <x-logo size="40" />
            <p>Every game you play,<br>remembered.</p>
        </div>
    </div>

    <div class="gt-auth__panel">
        <div class="gt-auth__card">
            <h1 class="gt-auth__title">{{ $title }}</h1>
            @if ($lead)
                <p class="gt-auth__lead">{{ $lead }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</section>
