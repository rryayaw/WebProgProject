@extends('layouts.minimal')

@section('title', 'Something went wrong · '.config('app.name'))

@section('content')
    <x-error-page code="500" title="Something broke on our side">
        It's not you. The error has been logged; please try again in a moment.
        <x-slot:actions>
            <a href="/" class="btn btn-primary">Back to home</a>
        </x-slot:actions>
    </x-error-page>
@endsection
