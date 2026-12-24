@extends('shared.layout_login')

@section('title', 'Verify your email')

@section('content')
    <main class="auth-card">
        <aside class="auth-aside">
            <a class="brand" href="{{ route('book') }}">
                <span class="brand-mark" aria-hidden="true">B</span>
                <span>{{ config('app.name', 'Bookstore') }}</span>
            </a>
            <div class="aside-copy">
                <h1>One last step.</h1>
                <p>Verify your email address to securely access your bookstore workspace.</p>
            </div>
            <div class="aside-foot">A better reading experience starts here.</div>
        </aside>

        <section class="auth-panel">
            <div class="auth-form">
                <h2>Check your inbox</h2>
                <p class="auth-intro">We sent a verification link to <strong>{{ auth()->user()->email }}</strong>. Open it to finish setting up your account.</p>

                @if (session('status') === 'verification-link-sent')
                    <div class="auth-message" role="status">A new verification link has been sent to your email address.</div>
                @endif

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="submit-button" type="submit">Resend verification email</button>
                </form>
                <form method="POST" action="{{ route('logout') }}" style="margin-top: 14px">
                    @csrf
                    <button class="text-button" type="submit">Sign out</button>
                </form>
            </div>
        </section>
    </main>
@endsection
