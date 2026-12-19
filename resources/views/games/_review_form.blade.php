{{--
    Write or edit a review. Expects $action, $method ('POST' or 'PATCH'),
    $review (null when new), $submit and $idPrefix (unique per form on the page).
    The score is a radio group of 1-10: it works without JS, and app.js adds
    the fill-up look and a describing word.
--}}
@php
    $idPrefix ??= 'review';
    $current = (int) old('rating', $review?->rating);
@endphp

<form method="POST" action="{{ $action }}" class="gt-review-form" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @error('game_id', 'review')
        <div class="gt-notice gt-notice--warning mb-4" role="alert"><x-icon name="alert" size="18" /><span>{{ $message }}</span></div>
    @enderror

    <fieldset class="gt-rate mb-4 @error('rating', 'review') is-invalid @enderror" data-rating-input
              @error('rating', 'review') aria-describedby="{{ $idPrefix }}-rating-error" @enderror>
        <legend class="form-label">Your score</legend>
        <div class="gt-rate__opts">
            @for ($i = 1; $i <= 10; $i++)
                <label class="gt-rate__opt">
                    <input type="radio" name="rating" value="{{ $i }}" @checked($current === $i) required>
                    <span class="gt-rate__num">{{ $i }}</span>
                    <span class="visually-hidden">out of 10</span>
                </label>
            @endfor
        </div>
        <p class="gt-rate__output" data-rating-output aria-hidden="true">1 is unplayable, 10 is a masterpiece.</p>
        @error('rating', 'review')
            <div id="{{ $idPrefix }}-rating-error" class="gt-error">{{ $message }}</div>
        @enderror
    </fieldset>

    <div class="mb-4">
        <label for="{{ $idPrefix }}-body" class="form-label">Your review</label>
        <textarea id="{{ $idPrefix }}-body" name="body" rows="5" minlength="20" maxlength="5000"
                  class="form-control @error('body', 'review') is-invalid @enderror"
                  aria-describedby="{{ $idPrefix }}-body-help @error('body', 'review') {{ $idPrefix }}-body-error @enderror"
                  placeholder="What worked, what didn't, who should play it?" required>{{ old('body', $review?->body) }}</textarea>
        @error('body', 'review')
            <div id="{{ $idPrefix }}-body-error" class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div id="{{ $idPrefix }}-body-help" class="form-text">At least 20 characters. Line breaks are kept.</div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        {{ $cancel ?? '' }}
    </div>
</form>
