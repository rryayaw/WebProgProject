@extends('layouts.app')

@section('title', 'My backlog · '.config('app.name'))

@section('content')
    <x-page-header title="My backlog" eyebrow="Your shelf">
        Every game you've logged. Change a status or the hours you've put in right here.
        <x-slot:actions>
            <a href="{{ route('games.index') }}" class="btn btn-secondary"><x-icon name="plus" size="18" />Add games</a>
        </x-slot:actions>
    </x-page-header>

    <nav aria-label="Filter by status">
        <ul class="gt-tabs">
            <li>
                <a href="{{ route('backlog.index') }}" class="gt-tab @if (! $status) is-active @endif" @if (! $status) aria-current="page" @endif>
                    All <span class="gt-tab__count">{{ $total }}</span>
                </a>
            </li>
            @foreach ($statuses as $tab)
                <li>
                    <a href="{{ route('backlog.index', ['status' => $tab]) }}" class="gt-tab gt-s-{{ $tab }} @if ($status === $tab) is-active @endif"
                       @if ($status === $tab) aria-current="page" @endif>
                        <span class="gt-tab__dot" aria-hidden="true"></span>{{ ucfirst($tab) }}
                        <span class="gt-tab__count">{{ $counts[$tab] ?? 0 }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if ($total === 0)
        <x-empty-state icon="layers" title="Your backlog is empty.">
            Find a game you're playing or want to play, and log it with one tap from its page.
            <x-slot:actions>
                <a href="{{ route('games.index') }}" class="btn btn-primary">Browse games</a>
            </x-slot:actions>
        </x-empty-state>
    @elseif ($entries->isEmpty())
        <x-empty-state icon="layers" title="No games marked as {{ $status }}." compact>
            Change a game's status on its page or from the "All" tab.
            <x-slot:actions>
                <a href="{{ route('backlog.index') }}" class="btn btn-secondary">Show all games</a>
            </x-slot:actions>
        </x-empty-state>
    @else
        <ul class="gt-shelf">
            @foreach ($entries as $entry)
                @php
                    $bag = $errors->getBag("entry{$entry->id}");
                    $currentStatus = $bag->any() ? old('status', $entry->status) : $entry->status;
                @endphp
                <li class="gt-shelf__row @if ($bag->any()) has-error @endif" id="entry-{{ $entry->id }}">
                    <a href="{{ route('games.show', $entry->game) }}" class="gt-shelf__cover" tabindex="-1" aria-hidden="true">
                        <x-cover :game="$entry->game" size="sm" decorative sizes="64px" :eager="$loop->index < 8" />
                    </a>

                    <div class="gt-shelf__info">
                        <h2 class="gt-shelf__title">
                            <a href="{{ route('games.show', $entry->game) }}" class="gt-link-quiet">{{ $entry->game->title }}</a>
                        </h2>
                        <p class="gt-shelf__meta">
                            <x-status-badge :status="$entry->status" />
                            @if ($entry->finished_at)
                                <span>Finished <time datetime="{{ $entry->finished_at->toDateString() }}">{{ $entry->finished_at->format('j M Y') }}</time></span>
                            @else
                                <span>Updated {{ $entry->updated_at->diffForHumans() }}</span>
                            @endif
                        </p>
                    </div>

                    {{-- Inline edit: status and hours, saved together. --}}
                    <form method="POST" action="{{ route('backlog.update', $entry) }}" class="gt-shelf__form" novalidate>
                        @csrf
                        @method('PATCH')
                        <div class="gt-shelf__field gt-shelf__field--status">
                            <label for="status-{{ $entry->id }}" class="gt-shelf__label">Status</label>
                            <select id="status-{{ $entry->id }}" name="status" class="form-select form-select-sm gt-status-select gt-s-{{ $currentStatus }}">
                                @foreach ($statuses as $option)
                                    <option value="{{ $option }}" @selected($currentStatus === $option)>{{ ucfirst($option) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="gt-shelf__field">
                            <label for="hours-{{ $entry->id }}" class="gt-shelf__label">Hours</label>
                            <div class="gt-input-unit">
                                <input id="hours-{{ $entry->id }}" type="number" name="hours_played" min="0" max="100000" inputmode="numeric"
                                       value="{{ $bag->any() ? old('hours_played') : $entry->hours_played }}"
                                       class="form-control form-control-sm gt-num @if ($bag->has('hours_played')) is-invalid @endif"
                                       @if ($bag->any()) aria-describedby="entry-{{ $entry->id }}-error" aria-invalid="true" @endif>
                                <span class="gt-input-unit__suffix" aria-hidden="true">h</span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-secondary gt-shelf__save">Save<span class="visually-hidden"> {{ $entry->game->title }}</span></button>
                    </form>

                    <form method="POST" action="{{ route('backlog.destroy', $entry) }}" class="gt-shelf__remove"
                          onsubmit="return confirm(@js("Remove \"{$entry->game->title}\" from your backlog?"))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger-ghost btn-icon" aria-label="Remove {{ $entry->game->title }} from your backlog">
                            <x-icon name="trash" size="18" />
                        </button>
                    </form>

                    @if ($bag->any())
                        <div id="entry-{{ $entry->id }}-error" class="gt-error gt-shelf__error" role="alert">{{ $bag->first() }}</div>
                    @endif
                </li>
            @endforeach
        </ul>

        {{ $entries->links() }}
    @endif
@endsection
