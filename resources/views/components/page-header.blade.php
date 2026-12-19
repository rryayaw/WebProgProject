{{-- Page title block: optional back link and eyebrow, title, lead text and actions. --}}
@props(['title', 'eyebrow' => null, 'back' => null, 'backLabel' => null])
<header {{ $attributes->merge(['class' => 'gt-page-header']) }}>
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="gt-back"><x-icon name="arrow-left" size="16" />{{ $backLabel }}</a>
            <br>
        @endif
        @if ($eyebrow)
            <span class="gt-eyebrow gt-eyebrow--accent">{{ $eyebrow }}</span>
        @endif
        <h1 class="gt-page-header__title">{{ $title }}</h1>
        @if ($slot->isNotEmpty())
            <p class="gt-page-header__lead">{{ $slot }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="gt-page-header__actions">{{ $actions }}</div>
    @endisset
</header>
