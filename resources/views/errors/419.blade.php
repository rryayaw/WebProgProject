@extends('layouts.app')

@section('title', 'Page expired · '.config('app.name'))

@section('content')
    <x-error-page code="419" title="This page timed out">
        You were away for a while, so the form expired to keep your account safe. Go back, refresh the page and try again.
        <x-slot:actions>
            <a href="{{ url()->previous() }}" class="btn btn-primary"><x-icon name="refresh" size="18" />Go back</a>
            <a href="{{ route('home') }}" class="btn btn-secondary">Home</a>
        </x-slot:actions>
    </x-error-page>
@endsection
