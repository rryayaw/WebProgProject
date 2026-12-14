@extends('layouts.app')

@section('title', 'Games · Admin · '.config('app.name'))

@section('content')
    <a href="{{ route('admin.index') }}" class="small text-decoration-none">&larr; Admin</a>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-1 mb-4">
        <h1 class="h3 mb-0">Games</h1>
        <a href="{{ route('admin.games.create') }}" class="btn btn-primary">Add game</a>
    </div>

    <form method="GET" action="{{ route('admin.games.index') }}" class="mb-3" style="max-width: 24rem">
        <div class="input-group">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search by title">
            <button type="submit" class="btn btn-outline-secondary">Search</button>
        </div>
    </form>

    @if ($games->isEmpty())
        <div class="alert alert-light border">
            @if ($search !== '')
                No games match "{{ $search }}". <a href="{{ route('admin.games.index') }}">Show all</a>
            @else
                The catalog is empty. <a href="{{ route('admin.games.create') }}">Add the first game</a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-body">
                <thead>
                    <tr>
                        <th style="width: 56px"></th>
                        <th>Title</th>
                        <th>Year</th>
                        <th>Genres</th>
                        <th class="text-end">Reviews</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($games as $game)
                        <tr>
                            <td>
                                @if ($game->cover_url)
                                    <img src="{{ $game->cover_url }}" alt="" width="40" height="60" class="rounded object-fit-cover">
                                @else
                                    <div class="rounded bg-secondary-subtle" style="width: 40px; height: 60px"></div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.games.edit', $game) }}" class="fw-semibold text-decoration-none">{{ $game->title }}</a>
                                <div class="small text-muted">/games/{{ $game->slug }}</div>
                            </td>
                            <td>{{ $game->release_year }}</td>
                            <td>
                                @foreach ($game->genres as $genre)
                                    <span class="badge text-bg-light border">{{ $genre->name }}</span>
                                @endforeach
                            </td>
                            <td class="text-end">{{ $game->reviews_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form method="POST" action="{{ route('admin.games.destroy', $game) }}" class="d-inline"
                                      onsubmit="return confirm(@js("Delete \"{$game->title}\"? Its reviews and backlog entries will be deleted too."))">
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

        {{ $games->links() }}
    @endif
@endsection
