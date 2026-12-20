{{-- Shared list page for genres and platforms. Expects $items, $title, $singular, $routePrefix. --}}
@extends('layouts.app')

@section('title', $title.' · Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header :title="$title">
        {{ $items->count() }} {{ Str::plural($singular, $items->count()) }}. Renaming one updates every game that uses it.
    </x-page-header>

    <div class="gt-admin-split gt-admin-split--terms">
        <section class="gt-panel align-self-start" aria-labelledby="add-title">
            <div class="gt-panel__body">
                <h2 id="add-title" class="gt-panel__title mb-3">Add a {{ $singular }}</h2>
                <form method="POST" action="{{ route($routePrefix.'.store') }}" novalidate>
                    @csrf
                    <label for="new-name" class="visually-hidden">Name</label>
                    <div class="d-flex gap-2">
                        <input id="new-name" type="text" name="name" value="{{ old('name') }}" placeholder="Name"
                               class="form-control @error('name') is-invalid @enderror" required
                               @error('name') aria-invalid="true" aria-describedby="new-name-error" @enderror>
                        <button type="submit" class="btn btn-primary"><x-icon name="plus" size="18" />Add</button>
                    </div>
                    @error('name')
                        <div id="new-name-error" class="gt-error">{{ $message }}</div>
                    @enderror
                </form>
            </div>
        </section>

        <div>
            @if ($items->isEmpty())
                <x-empty-state icon="tag" title="No {{ Str::plural($singular) }} yet." compact>
                    Add the first one with the form.
                </x-empty-state>
            @else
                <div class="gt-panel">
                    <table class="gt-table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col" class="is-num">Games</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td class="is-num">{{ $item->games_count }}</td>
                                    <td>
                                        <div class="gt-table__actions">
                                            <a href="{{ route($routePrefix.'.edit', $item) }}" class="btn btn-sm btn-secondary"><x-icon name="pencil" size="16" />Rename<span class="visually-hidden"> {{ $item->name }}</span></a>
                                            <form method="POST" action="{{ route($routePrefix.'.destroy', $item) }}"
                                                  onsubmit="return confirm(@js("Delete {$singular} \"{$item->name}\"? {$item->games_count} game(s) will lose it."))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger-ghost btn-icon" aria-label="Delete {{ $item->name }}" title="Delete">
                                                    <x-icon name="trash" size="16" />
                                                </button>
                                            </form>
                                        </div>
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
