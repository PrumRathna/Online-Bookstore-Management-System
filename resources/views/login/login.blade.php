@extends('shared.layout_login')

@section('title', 'Sign in')

@section('content')
    <main class="login-shell">
        <section class="login-card" aria-label="Sign in">
            <div class="login-hero">
                <div class="login-hero-content">
                    <h1>Welcome Back</h1>
                    <p>Join our private network to discover job opportunities and connect with professionals.</p>
                </div>
            </div>

            <div class="login-form-panel">
                <form class="login-form" method="POST" action="{{ route('login.authenticate') }}">
                    @csrf
                    <h2>Sign in</h2>

                    @if ($errors->any())
                        <div class="error" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="text" value="{{ old('email') }}"
                            placeholder="john@readymadeui.com" autocomplete="email" autofocus>
                    </div>

                    <div class="field password-field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" placeholder="••••••••"
                            autocomplete="current-password">
                        <button class="toggle-password" type="button" aria-label="Show password"
                            onclick="togglePassword()">&#128065;</button>
                    </div>

                    <div class="form-options">
                        <label class="remember" for="remember">
                            <input id="remember" name="remember" type="checkbox" value="1"
                                @checked(old('remember'))>
                            <span>Remember me</span>
                        </label>
                        <a href="#">Forgot password?</a>
                    </div>

                    <button class="submit-button" type="submit">Sign in</button>

                    <div class="divider"><span>or</span></div>

                    <button class="google-button" type="button">
                        <span class="google-icon">G</span> Sign in with Google
                    </button>

                    <p class="signup">Don't have an account? <a href="#">Sign up</a></p>
                </form>
            </div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');
            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        }
    </script>
@endsection