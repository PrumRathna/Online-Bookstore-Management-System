@extends('shared.layout_login')

@section('title', 'Log In')

@section('content')
    <div class="auth-stage">
        <div class="shape shape-cube" aria-hidden="true"></div>
        <div class="shape shape-cross" aria-hidden="true"></div>
        <div class="shape shape-ring" aria-hidden="true"></div>
        <div class="shape shape-sphere" aria-hidden="true"></div>
        <div class="shape shape-capsule" aria-hidden="true"></div>
        <div class="shape shape-stick" aria-hidden="true"></div>

        <main class="glass-card">
            <div class="glass-header">
                <h1 class="glass-title">Log In</h1>
                <a class="glass-brand" href="{{ route('book') }}">
                    <span class="glass-brand-dot" aria-hidden="true">B</span>
                    <span>Bookstore</span>
                </a>
            </div>

            @if (session('status'))
                <div class="auth-message" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.authenticate') }}">
                @csrf
                <div class="glass-grid">
                    <div class="pill-fields">
                        <div class="pill-input-wrap">
                            <label class="sr-only" for="email" style="position:absolute;left:-9999px">Email or username</label>
                            <input class="pill-input" id="email" name="email" type="text" value="{{ old('email') }}"
                                placeholder="Email or Username" autocomplete="username" required autofocus>
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pill-input-wrap">
                            <label class="sr-only" for="password" style="position:absolute;left:-9999px">Password</label>
                            <input class="pill-input has-toggle" id="password" name="password" type="password"
                                placeholder="Password" autocomplete="current-password" required>
                            <button class="toggle-password" type="button" aria-label="Show password"
                                onclick="togglePassword()">Show</button>
                            @error('password')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="glass-meta-row">
                            <label class="remember" for="remember">
                                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                                <span>Remember me</span>
                            </label>
                            <a href="{{ route('password.request') }}">Forgot password?</a>
                        </div>
                    </div>

                    <div class="glass-actions">
                        <button class="glass-submit" type="submit">Log In</button>
                        <p class="glass-switch">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
                        <div class="glass-or">Or</div>

                        <button class="social-pill" type="button" disabled title="Google sign-in coming soon">
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.9 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12S6.8 21.5 12 21.5c6.9 0 9.6-4.8 9.6-7.3 0-.5-.1-.9-.1-1.3H12z"/>
                            </svg>
                            <span>Log in with Google</span>
                        </button>

                        <button class="social-pill" type="button" disabled title="Facebook sign-in coming soon">
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" fill="#3B5998"/>
                                <path fill="#FFFFFF" d="M13.5 12.8h2l.3-2.3h-2.3V9c0-.7.2-1.1 1.2-1.1h1.2V5.8c-.2 0-.9-.1-1.8-.1-1.8 0-3 1.1-3 3.1v1.7H9.2v2.3h1.9v5.7h2.4v-5.7z"/>
                            </svg>
                            <span>Log in with Facebook</span>
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>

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
