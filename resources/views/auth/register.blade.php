@extends('layouts.app')

@section('title', 'Sign up · '.config('app.name'))

@section('hero')
    <x-auth-shell title="Create an account" lead="Free, and it takes half a minute. Then log your first game.">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       required autofocus autocomplete="name"
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required autocomplete="username" inputmode="email"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="new-password"
                       aria-describedby="password-help @error('password') password-error @enderror"
                       @error('password') aria-invalid="true" @enderror>
                @error('password')
                    <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="password-help" class="form-text">At least 8 characters.</div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">Create account</button>
        </form>

        <p class="gt-auth__switch">Already have an account? <a href="{{ route('login') }}" class="gt-link">Log in</a></p>
    </x-auth-shell>
@endsection
