@extends('layouts.app')

@section('title', 'Forbidden · '.config('app.name'))

@section('content')
    <x-error-page code="403" title="You don't have access to this page">
        {{ $exception->getMessage() ?: 'This action is not allowed.' }}
        <x-slot:actions>
            <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
            <a href="{{ route('games.index') }}" class="btn btn-secondary">Browse games</a>
        </x-slot:actions>
    </x-error-page>
@endsection
