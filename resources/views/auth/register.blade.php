@extends('shared.layout_login')

@section('title', 'Sign Up')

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
                <h1 class="glass-title">Sign Up</h1>
                <a class="glass-brand" href="{{ route('book') }}">
                    <span class="glass-brand-dot" aria-hidden="true">B</span>
                    <span>Bookstore</span>
                </a>
            </div>

            @if ($errors->any())
                <div class="auth-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="glass-grid">
                    <div class="pill-fields">
                        <div class="pill-input-wrap">
                            <label class="sr-only" for="name" style="position:absolute;left:-9999px">Full Name</label>
                            <input class="pill-input" id="name" name="name" type="text" value="{{ old('name') }}"
                                placeholder="Full Name" autocomplete="name" maxlength="255" required autofocus>
                            @error('name')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pill-input-wrap">
                            <label class="sr-only" for="email" style="position:absolute;left:-9999px">Email Address</label>
                            <input class="pill-input" id="email" name="email" type="email" value="{{ old('email') }}"
                                placeholder="Email Address" autocomplete="email" maxlength="255" required>
                            @error('email')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pill-input-wrap">
                            <label class="sr-only" for="password" style="position:absolute;left:-9999px">Password</label>
                            <input class="pill-input" id="password" name="password" type="password"
                                placeholder="Password" autocomplete="new-password" minlength="8" required>
                            @error('password')
                                <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pill-input-wrap">
                            <label class="sr-only" for="password_confirmation" style="position:absolute;left:-9999px">Confirm Password</label>
                            <input class="pill-input" id="password_confirmation" name="password_confirmation"
                                type="password" placeholder="Confirm Password" autocomplete="new-password"
                                minlength="8" required>
                        </div>
                    </div>

                    <div class="glass-actions">
                        <button class="glass-submit" type="submit">Sign Up</button>
                        <p class="glass-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
                        <div class="glass-or">Or</div>

                        <button class="social-pill" type="button" disabled title="Google sign-up coming soon">
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.9 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12S6.8 21.5 12 21.5c6.9 0 9.6-4.8 9.6-7.3 0-.5-.1-.9-.1-1.3H12z"/>
                            </svg>
                            <span>Sign up with Google</span>
                        </button>

                        <button class="social-pill" type="button" disabled title="Facebook sign-up coming soon">
                            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" fill="#3B5998"/>
                                <path fill="#FFFFFF" d="M13.5 12.8h2l.3-2.3h-2.3V9c0-.7.2-1.1 1.2-1.1h1.2V5.8c-.2 0-.9-.1-1.8-.1-1.8 0-3 1.1-3 3.1v1.7H9.2v2.3h1.9v5.7h2.4v-5.7z"/>
                            </svg>
                            <span>Sign up with Facebook</span>
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
@endsection
