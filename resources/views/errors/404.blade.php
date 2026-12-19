@extends('layouts.app')

@section('title', 'Page not found · '.config('app.name'))

@section('content')
    <x-error-page code="404" title="This level doesn't exist.">
        The page you're looking for was moved, deleted or never shipped. Try searching for the game instead.
        <x-slot:actions>
            <form method="GET" action="{{ route('games.index') }}" role="search" class="gt-error-page__search">
                <div class="gt-search gt-search--lg">
                    <x-icon name="search" size="20" class="gt-search__icon" />
                    <label for="notfound-search" class="visually-hidden">Search games</label>
                    <input id="notfound-search" type="search" name="q" class="gt-search__input" placeholder="Search games">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
            <a href="{{ route('home') }}" class="btn btn-ghost"><x-icon name="arrow-left" size="18" />Back to home</a>
        </x-slot:actions>
    </x-error-page>
@endsection
