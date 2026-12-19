@extends('layouts.app')

@section('title', 'Log in · '.config('app.name'))

@section('hero')
    @php
        // Sent here from a members-only page (backlog, dashboard, profile...)? Say so.
        $intended = (string) session('url.intended');
        $lead = match (true) {
            str_contains($intended, '/backlog') => 'Log in to see your backlog.',
            str_contains($intended, '/dashboard') => 'Log in to see your stats.',
            str_contains($intended, '/admin') => 'Log in with an admin account to manage the catalog.',
            str_contains($intended, '/games/') => "Log in and we'll take you back to that game.",
            default => 'Welcome back. Your backlog is where you left it.',
        };
    @endphp
    <x-auth-shell title="Log in" :lead="$lead">
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            @error('email')
                <div class="gt-notice gt-notice--danger mb-4" role="alert"><x-icon name="alert" size="18" /><span>{{ $message }}</span></div>
            @enderror

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required autofocus autocomplete="username" inputmode="email"
                       @error('email') aria-invalid="true" @enderror>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required autocomplete="current-password"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input id="remember" type="checkbox" name="remember" class="form-check-input" @checked(old('remember'))>
                <label for="remember" class="form-check-label">Keep me logged in</label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">Log in</button>
        </form>

        <p class="gt-auth__switch">New here? <a href="{{ route('register') }}" class="gt-link">Create an account</a></p>

        <details class="gt-auth__demo">
            <summary>Trying the demo?</summary>
            <p>Log in as <code>user1@demo.test</code> … <code>user5@demo.test</code>, or <code>admin@demo.test</code> for the admin area. The password is <code>password</code>.</p>
        </details>
    </x-auth-shell>
@endsection
