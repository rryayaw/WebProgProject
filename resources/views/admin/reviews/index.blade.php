@extends('layouts.app')

@section('title', 'Reviews · Admin · '.config('app.name'))

@section('content')
    <a href="{{ route('admin.index') }}" class="small text-decoration-none">&larr; Admin</a>
    <h1 class="h3 mt-1 mb-1">Reviews</h1>
    <p class="text-muted mb-4">Newest first. Delete anything that's spam or abusive.</p>

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="mb-3" style="max-width: 24rem">
        <div class="input-group">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search review text">
            <button type="submit" class="btn btn-outline-secondary">Search</button>
        </div>
    </form>

    @forelse ($reviews as $review)
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <span class="badge text-bg-primary me-1">{{ $review->rating }}/10</span>
                        <strong>{{ $review->game->title }}</strong>
                        <div class="small text-muted">
                            by {{ $review->user->name }} ({{ $review->user->email }})
                            · {{ $review->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                          onsubmit="return confirm(@js("Delete this review by {$review->user->name}?"))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
                <p class="card-text mt-2 mb-0">{{ $review->body }}</p>
            </div>
        </div>
    @empty
        <div class="alert alert-light border">
            @if ($search !== '')
                No reviews match "{{ $search }}". <a href="{{ route('admin.reviews.index') }}">Show all</a>
            @else
                No reviews yet.
            @endif
        </div>
    @endforelse

    {{ $reviews->links() }}
@endsection
