@extends('shared.layout_login')

@section('title', 'Choose a new password')

@section('content')
    <main class="auth-card">
        <aside class="auth-aside">
            <a class="brand" href="{{ route('book') }}">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span>{{ config('app.name', 'Bookstore') }}</span>
            </a>
            <div class="aside-copy">
                <h1>Choose a new password.</h1>
                <p>Use a strong password you haven’t used for this account before.</p>
            </div>
            <div class="aside-foot">A better reading experience starts here.</div>
        </aside>

        <section class="auth-panel">
            <form class="auth-form" method="POST" action="{{ route('password.update') }}">
                @csrf
                <h2>Reset password</h2>
                <p class="auth-intro">Your new password must be at least 8 characters.</p>

                @if ($errors->any())
                    <div class="auth-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}"
                        autocomplete="email" required autofocus>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">New password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" minlength="8" required>
                </div>

                <button class="submit-button" type="submit">Save new password</button>
            </form>
        </section>
    </main>
@endsection
