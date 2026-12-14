{{-- Shared list page for genres and platforms. Expects $items, $title, $singular, $routePrefix. --}}
@extends('layouts.app')

@section('title', $title.' · Admin · '.config('app.name'))

@section('content')
    <a href="{{ route('admin.index') }}" class="small text-decoration-none">&larr; Admin</a>
    <h1 class="h3 mt-1 mb-4">{{ $title }}</h1>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6">Add a {{ $singular }}</h2>
                    <form method="POST" action="{{ route($routePrefix.'.store') }}" novalidate>
                        @csrf
                        <div class="input-group has-validation">
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Name"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            <button type="submit" class="btn btn-primary">Add</button>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            @if ($items->isEmpty())
                <div class="alert alert-light border">No {{ Str::plural($singular) }} yet. Add the first one on the left.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle bg-body">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="text-end">Games</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-end">{{ $item->games_count }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route($routePrefix.'.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Rename</a>
                                        <form method="POST" action="{{ route($routePrefix.'.destroy', $item) }}" class="d-inline"
                                              onsubmit="return confirm(@js("Delete {$singular} \"{$item->name}\"? {$item->games_count} game(s) will lose it."))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
