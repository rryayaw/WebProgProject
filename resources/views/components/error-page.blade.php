{{-- Shared error page body: a big outlined status code, a title, a message and ways out. --}}
@props(['code', 'title'])
<section class="gt-error-page" aria-labelledby="error-title">
    <p class="gt-error-page__code" aria-hidden="true">{{ $code }}</p>
    <div class="gt-error-page__body">
        {{-- The big numeral is decorative; this gives the code to screen readers. --}}
        <span class="visually-hidden">Error {{ $code }}</span>
        <h1 id="error-title" class="gt-error-page__title">{{ $title }}</h1>
        <p class="gt-error-page__text">{{ $slot }}</p>
        @isset($actions)
            <div class="gt-error-page__actions">{{ $actions }}</div>
        @endisset
    </div>
</section>
