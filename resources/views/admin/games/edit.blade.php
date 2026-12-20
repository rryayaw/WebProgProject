@extends('layouts.app')

@section('title', 'Edit '.$game->title.' · Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header :title="'Edit '.$game->title" :back="route('admin.games.index')" back-label="All games">
        <x-slot:actions>
            <a href="{{ route('games.show', $game) }}" class="btn btn-secondary">View on site<x-icon name="arrow-right" size="16" /></a>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.games._form')

        <div class="gt-form-bar">
            <button type="submit" class="btn btn-primary btn-lg">Save changes</button>
            <a href="{{ route('admin.games.index') }}" class="btn btn-ghost btn-lg">Cancel</a>
        </div>
    </form>
@endsection
