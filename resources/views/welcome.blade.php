@extends('layouts.app')

@section('content')
    <div class="p-5 bg-body rounded-3 border">
        <h1 class="display-5 fw-bold">{{ config('app.name') }}</h1>
        <p class="lead">Laravel {{ app()->version() }} with Bootstrap 5 is up and running.</p>
    </div>
@endsection
