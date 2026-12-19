@extends('layouts.minimal')

@section('title', 'Down for maintenance · '.config('app.name'))

@section('content')
    <x-error-page code="503" title="Down for maintenance">
        We're installing an update. Check back in a few minutes.
    </x-error-page>
@endsection
