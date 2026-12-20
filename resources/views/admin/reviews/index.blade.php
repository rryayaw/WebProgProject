@extends('layouts.app')

@section('title', 'Reviews · Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header title="Reviews">
        {{ $reviews->total() }} {{ Str::plural('review', $reviews->total()) }}@if ($search !== '') matching “{{ $search }}”@endif, newest first.
    </x-page-header>

    <form method="GET" action="{{ route('admin.reviews.index') }}" role="search" class="gt-admin-search">
        <div class="gt-search">
            <x-icon name="search" size="18" class="gt-search__icon" />
            <label for="review-q" class="visually-hidden">Search review text</label>
            <input id="review-q" type="search" name="q" value="{{ $search }}" class="gt-search__input" placeholder="Search review text" data-search-primary>
        </div>
        <button type="submit" class="btn btn-secondary">Search</button>
        @if ($search !== '')
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>

    @if ($reviews->isEmpty())
        @if ($search !== '')
            <x-empty-state icon="search" title="No reviews match “{{ $search }}”." compact>
                <x-slot:actions><a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Show all</a></x-slot:actions>
            </x-empty-state>
        @else
            <x-empty-state icon="message" title="No reviews yet." compact>
                Reviews people write on game pages show up here for moderation.
            </x-empty-state>
        @endif
    @else
        <div class="gt-review-list">
            @foreach ($reviews as $review)
                <x-review :review="$review" show-game heading-level="2">
                    <x-slot:actions>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                              onsubmit="return confirm(@js("Delete this review by {$review->user->name}?"))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><x-icon name="trash" size="16" />Delete</button>
                        </form>
                    </x-slot:actions>
                    <p class="gt-review__email">{{ $review->user->email }}</p>
                </x-review>
            @endforeach
        </div>

        {{ $reviews->links() }}
    @endif
@endsection
