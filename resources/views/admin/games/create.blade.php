@extends('layouts.app')

@section('title', 'Add game · Admin · '.config('app.name'))

@section('content')
    @include('admin._nav')

    <x-page-header title="Add game" :back="route('admin.games.index')" back-label="All games" />

    <form method="POST" action="{{ route('admin.games.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.games._form')

        <div class="gt-form-bar">
            <button type="submit" class="btn btn-primary btn-lg">Add game</button>
            <a href="{{ route('admin.games.index') }}" class="btn btn-ghost btn-lg">Cancel</a>
        </div>
    </form>
@endsection
