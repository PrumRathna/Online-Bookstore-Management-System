@extends('shared.layout_login')

@section('title', 'Create account')

@section('content')
    <main class="auth-card">
        <aside class="auth-aside">
            <a class="brand" href="{{ route('book') }}">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span>{{ config('app.name', 'Bookstore') }}</span>
            </a>
            <div class="aside-copy">
                <h1>Your next chapter starts here.</h1>
                <p>Create an account to access your bookstore workspace. We’ll send a verification link to your email.</p>
            </div>
            <div class="aside-foot">A better reading experience starts here.</div>
        </aside>

        <section class="auth-panel">
            <form class="auth-form" method="POST" action="{{ route('register.store') }}">
                @csrf
                <h2>Create your account</h2>
                <p class="auth-intro">Enter your details to get started.</p>

                @if ($errors->any())
                    <div class="auth-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <div class="field">
                    <label for="name">Full name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                        autocomplete="name" maxlength="255" required autofocus>
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                        autocomplete="email" maxlength="255" required>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" minlength="8" required>
                </div>

                <button class="submit-button" type="submit">Create account</button>
                <p class="auth-footer">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
            </form>
        </section>
    </main>
@endsection
