@extends('layouts.app')

@section('title', 'Forbidden · '.config('app.name'))

@section('content')
    <div class="text-center py-5">
        <p class="display-4 fw-bold text-muted">403</p>
        <h1 class="h4">You don't have access to this page</h1>
        <p class="text-muted">{{ $exception->getMessage() ?: 'This action is not allowed.' }}</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
    </div>
@endsection
