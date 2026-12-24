@extends('shared.layout_login')

@section('title', 'Reset password')

@section('content')
    <main class="auth-card">
        <aside class="auth-aside">
            <a class="brand" href="{{ route('book') }}">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span>{{ config('app.name', 'Bookstore') }}</span>
            </a>
            <div class="aside-copy">
                <h1>Let’s get you back in.</h1>
                <p>We’ll email a secure link so you can choose a new password.</p>
            </div>
            <div class="aside-foot">A better reading experience starts here.</div>
        </aside>

        <section class="auth-panel">
            <form class="auth-form" method="POST" action="{{ route('password.email') }}">
                @csrf
                <h2>Forgot your password?</h2>
                <p class="auth-intro">Enter the email address on your account and we’ll send you a reset link.</p>

                @if (session('status'))
                    <div class="auth-message" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="auth-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                        autocomplete="email" required autofocus>
                </div>

                <button class="submit-button" type="submit">Email password reset link</button>
                <p class="auth-footer"><a href="{{ route('login') }}">Back to sign in</a></p>
            </form>
        </section>
    </main>
@endsection
