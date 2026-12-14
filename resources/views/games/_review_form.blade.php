{{-- Write or edit a review. Expects $action, $method ('POST' or 'PATCH'), $review (null when new) and $submit. --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @error('game_id', 'review')
        <div class="alert alert-warning py-2">{{ $message }}</div>
    @enderror

    <div class="mb-3" style="max-width: 12rem">
        <label for="rating" class="form-label">Rating</label>
        <select id="rating" name="rating" class="form-select @error('rating', 'review') is-invalid @enderror" required>
            <option value="">Choose…</option>
            @for ($i = 10; $i >= 1; $i--)
                <option value="{{ $i }}" @selected((int) old('rating', $review?->rating) === $i)>{{ $i }} / 10</option>
            @endfor
        </select>
        @error('rating', 'review')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="body" class="form-label">Your review</label>
        <textarea id="body" name="body" rows="4" minlength="20"
                  class="form-control @error('body', 'review') is-invalid @enderror"
                  placeholder="What did you think? At least 20 characters." required>{{ old('body', $review?->body) }}</textarea>
        @error('body', 'review')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">{{ $submit }}</button>
</form>
