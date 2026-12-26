@extends('shared.layout_login')

@section('title', 'Sign in')

@section('content')
    <main class="auth-card">
        <aside class="auth-aside">
            <a class="brand" href="{{ route('book') }}">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span>{{ config('app.name', 'Bookstore') }}</span>
            </a>
            <div class="aside-copy">
                <h1>Good to have you back.</h1>
                <p>Sign in to continue to your account and manage your bookstore workspace.</p>
            </div>
            <div class="aside-foot">A better reading experience starts here.</div>
        </aside>

        <section class="auth-panel">
            <form class="auth-form" method="POST" action="{{ route('login.authenticate') }}">
                @csrf
                <h2>Welcome back</h2>
                <p class="auth-intro">Enter your email or username and password to sign in.</p>

                @if (session('status'))
                    <div class="auth-message" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="auth-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <div class="field">
                    <label for="email">Email or username</label>
                    <input id="email" name="email" type="text" value="{{ old('email') }}"
                        placeholder="you@example.com or admin" autocomplete="username" required autofocus>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-input">
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        <button class="toggle-password" type="button" aria-label="Show password"
                            onclick="togglePassword()">Show</button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">
                    <label class="remember" for="remember">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>

                <button class="submit-button" type="submit">Sign in</button>
                <p class="auth-footer">New here? <a href="{{ route('register') }}">Create an account</a></p>
            </form>
        </section>
    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');
            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';
            button.textContent = isPassword ? 'Hide' : 'Show';
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        }
    </script>
@endsection
