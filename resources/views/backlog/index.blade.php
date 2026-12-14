@extends('layouts.app')

@section('title', 'My backlog · '.config('app.name'))

@section('content')
    <h1 class="h3 mb-3">My backlog</h1>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a href="{{ route('backlog.index') }}" class="nav-link @if (! $status) active @endif" @if (! $status) aria-current="page" @endif>
                All <span class="badge text-bg-secondary">{{ $total }}</span>
            </a>
        </li>
        @foreach ($statuses as $tab)
            <li class="nav-item">
                <a href="{{ route('backlog.index', ['status' => $tab]) }}" class="nav-link @if ($status === $tab) active @endif"
                   @if ($status === $tab) aria-current="page" @endif>
                    {{ ucfirst($tab) }} <span class="badge text-bg-secondary">{{ $counts[$tab] ?? 0 }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @if ($total === 0)
        <div class="text-center text-muted py-5">
            <p class="fs-5 mb-2">Your backlog is empty.</p>
            <a href="{{ route('games.index') }}" class="btn btn-primary">Browse games</a>
        </div>
    @elseif ($entries->isEmpty())
        <p class="text-muted py-4">No games marked as {{ $status }}.</p>
    @else
        <div class="list-group shadow-sm mb-4">
            @foreach ($entries as $entry)
                @php($bag = $errors->getBag("entry{$entry->id}"))
                <div class="list-group-item py-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('games.show', $entry->game) }}" class="flex-shrink-0" style="width: 48px">
                            @include('games._cover', ['game' => $entry->game])
                        </a>

                        <div class="flex-grow-1" style="min-width: 10rem">
                            <a href="{{ route('games.show', $entry->game) }}" class="fw-semibold text-body text-decoration-none">{{ $entry->game->title }}</a>
                            <div class="small text-muted">
                                @if ($entry->finished_at)
                                    Finished {{ $entry->finished_at->format('j M Y') }}
                                @else
                                    Updated {{ $entry->updated_at->diffForHumans() }}
                                @endif
                            </div>
                        </div>

                        {{-- Inline edit: status and hours, saved together. --}}
                        <form method="POST" action="{{ route('backlog.update', $entry) }}" class="d-flex flex-wrap align-items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <label for="status-{{ $entry->id }}" class="visually-hidden">Status</label>
                            <select id="status-{{ $entry->id }}" name="status" class="form-select form-select-sm" style="width: 8rem">
                                @foreach ($statuses as $option)
                                    <option value="{{ $option }}" @selected($entry->status === $option)>{{ ucfirst($option) }}</option>
                                @endforeach
                            </select>
                            <div class="input-group input-group-sm" style="width: 8rem">
                                <input id="hours-{{ $entry->id }}" type="number" name="hours_played" min="0" max="100000"
                                       value="{{ $bag->any() ? old('hours_played') : $entry->hours_played }}"
                                       class="form-control @if ($bag->has('hours_played')) is-invalid @endif"
                                       aria-label="Hours played">
                                <span class="input-group-text">h</span>
                            </div>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                        </form>

                        <form method="POST" action="{{ route('backlog.destroy', $entry) }}"
                              onsubmit="return confirm(@js("Remove \"{$entry->game->title}\" from your backlog?"))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-danger">Remove</button>
                        </form>
                    </div>

                    @if ($bag->any())
                        <div class="text-danger small mt-2">{{ $bag->first() }}</div>
                    @endif
                </div>
            @endforeach
        </div>

        {{ $entries->links() }}
    @endif
@endsection
