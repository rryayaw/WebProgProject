@extends('layouts.app')

@section('title', 'Add game · Admin · '.config('app.name'))

@section('content')
    <a href="{{ route('admin.games.index') }}" class="small text-decoration-none">&larr; Games</a>
    <h1 class="h3 mt-1 mb-4">Add game</h1>

    <form method="POST" action="{{ route('admin.games.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.games._form')

        <button type="submit" class="btn btn-primary mt-2">Add game</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-link mt-2">Cancel</a>
    </form>
@endsection
