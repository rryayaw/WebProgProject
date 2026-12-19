@extends('layouts.app')

@section('title', 'Too many attempts · '.config('app.name'))

@section('content')
    <x-error-page code="429" title="Too many attempts">
        Take a breather. Wait a minute, then try again.
        <x-slot:actions>
            <a href="{{ route('home') }}" class="btn btn-secondary">Back to home</a>
        </x-slot:actions>
    </x-error-page>
@endsection
