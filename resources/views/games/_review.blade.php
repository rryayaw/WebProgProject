{{-- One review in the list. Expects $review with user loaded. --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
                <span class="badge text-bg-primary me-1">{{ $review->rating }}/10</span>
                <strong>{{ $review->user->name }}</strong>
                <span class="small text-muted">
                    · {{ $review->created_at->diffForHumans() }}
                    @if ($review->updated_at->gt($review->created_at))
                        (edited)
                    @endif
                </span>
            </div>
            @if (auth()->id() !== $review->user_id)
                @can('delete', $review)
                    {{-- Only admins reach this: moderation of someone else's review. --}}
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                          onsubmit="return confirm(@js("Delete {$review->user->name}'s review?"))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                @endcan
            @endif
        </div>
        <p class="card-text mt-2 mb-0" style="white-space: pre-line">{{ $review->body }}</p>
    </div>
</div>
