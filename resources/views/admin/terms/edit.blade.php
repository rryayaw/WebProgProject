{{-- Shared rename page for genres and platforms. Expects $item, $singular, $routePrefix. --}}
@extends('layouts.app')

@section('title', 'Rename '.$singular.' · Admin · '.config('app.name'))

@section('content')
    <a href="{{ route($routePrefix.'.index') }}" class="small text-decoration-none">&larr; {{ Str::plural(ucfirst($singular)) }}</a>
    <h1 class="h3 mt-1 mb-4">Rename {{ $singular }}</h1>

    <div class="card shadow-sm" style="max-width: 32rem">
        <div class="card-body">
            <form method="POST" action="{{ route($routePrefix.'.update', $item) }}" novalidate>
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route($routePrefix.'.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
