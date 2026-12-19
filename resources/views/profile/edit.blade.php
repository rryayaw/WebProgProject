@extends('layouts.app')

@section('title', 'Profile · '.config('app.name'))

@section('content')
    <header class="gt-profile-head">
        <x-avatar :name="$user->name" size="xl" />
        <div class="min-w-0">
            <span class="gt-eyebrow gt-eyebrow--accent">Profile</span>
            <h1 class="gt-profile-head__name">{{ $user->name }}</h1>
            <p class="gt-profile-head__meta">
                {{ $user->email }}
                @if ($user->created_at)
                    <span aria-hidden="true">·</span> Member since {{ $user->created_at->format('F Y') }}
                @endif
                @if ($user->isAdmin())
                    <span class="gt-nav__tag ms-1">Admin</span>
                @endif
            </p>
        </div>
    </header>

    <div class="gt-settings">
        <section class="gt-settings__row" aria-labelledby="details-title">
            <div class="gt-settings__intro">
                <h2 id="details-title" class="gt-settings__title">Account details</h2>
                <p>Your name is shown next to your reviews. Your email is only used to log in.</p>
            </div>
            <div class="gt-panel">
                <form method="POST" action="{{ route('profile.update') }}" class="gt-panel__body gt-panel__body--roomy" novalidate>
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required autocomplete="name"
                               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name')
                            <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required autocomplete="username" inputmode="email"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Save details</button>
                </form>
            </div>
        </section>

        <section class="gt-settings__row" aria-labelledby="password-title">
            <div class="gt-settings__intro">
                <h2 id="password-title" class="gt-settings__title">Password</h2>
                <p>Use at least 8 characters. You'll stay logged in on this device.</p>
            </div>
            <div class="gt-panel">
                <form method="POST" action="{{ route('profile.password') }}" class="gt-panel__body gt-panel__body--roomy" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password</label>
                        <input id="current_password" type="password" name="current_password"
                               class="form-control @error('current_password', 'password') is-invalid @enderror"
                               required autocomplete="current-password"
                               @error('current_password', 'password') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                        @error('current_password', 'password')
                            <div id="current-password-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="password" class="form-label">New password</label>
                            <input id="password" type="password" name="password"
                                   class="form-control @error('password', 'password') is-invalid @enderror"
                                   required autocomplete="new-password"
                                   @error('password', 'password') aria-invalid="true" aria-describedby="new-password-error" @enderror>
                            @error('password', 'password')
                                <div id="new-password-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="password_confirmation" class="form-label">Confirm new password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   class="form-control" required autocomplete="new-password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-secondary"><x-icon name="lock" size="18" />Change password</button>
                </form>
            </div>
        </section>

        <section class="gt-settings__row" aria-labelledby="session-title">
            <div class="gt-settings__intro">
                <h2 id="session-title" class="gt-settings__title">Session</h2>
                <p>Done for now? Your backlog will be here when you get back.</p>
            </div>
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary"><x-icon name="log-out" size="18" />Log out</button>
                </form>
            </div>
        </section>
    </div>
@endsection
