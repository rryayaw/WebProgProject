@extends('layouts.app')

@section('title', 'Edit '.$game->title.' · Admin · '.config('app.name'))

@section('content')
    <a href="{{ route('admin.games.index') }}" class="small text-decoration-none">&larr; Games</a>
    <h1 class="h3 mt-1 mb-4">Edit {{ $game->title }}</h1>

    <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.games._form')

        <button type="submit" class="btn btn-primary mt-2">Save changes</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-link mt-2">Cancel</a>
    </form>
@endsection
