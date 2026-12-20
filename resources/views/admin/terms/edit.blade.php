{{-- Shared rename page for genres and platforms. Expects $item, $singular, $routePrefix. --}}
@extends('layouts.app')

@section('title', 'Rename '.$singular.' · Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header :title="'Rename '.$singular" :back="route($routePrefix.'.index')" :back-label="Str::plural(ucfirst($singular))" />

    <section class="gt-panel" style="max-width: 32rem">
        <form method="POST" action="{{ route($routePrefix.'.update', $item) }}" class="gt-panel__body gt-panel__body--roomy" novalidate>
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="form-label">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required autofocus
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route($routePrefix.'.index') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </section>
@endsection
