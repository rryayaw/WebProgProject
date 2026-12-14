@extends('layouts.app')

@section('title', 'Admin · '.config('app.name'))

@section('content')
    <h1 class="h3 mb-1">Admin</h1>
    <p class="text-muted mb-4">Manage the catalog and moderate reviews.</p>

    <div class="row g-3">
        @foreach (['games' => 'Add, edit and delete games and their covers.',
                   'genres' => 'Manage the list of genres.',
                   'platforms' => 'Manage the list of platforms.',
                   'reviews' => 'Remove spam or abusive reviews.'] as $section => $text)
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 card-title">{{ ucfirst($section) }}</h2>
                        <p class="card-text text-muted small">{{ $text }}</p>
                        @if (Route::has("admin.{$section}.index"))
                            <a href="{{ route("admin.{$section}.index") }}" class="btn btn-sm btn-primary stretched-link">Manage</a>
                        @else
                            <span class="badge text-bg-secondary">Coming soon</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
