<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sign in') | {{ config('app.name', 'Laravel') }}</title>
    <style>
        :root {
            --blue: #2161f5;
            --ink: #071a3c;
            --muted: #64748b;
            --border: #cbd5e1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            background: #f8fafc;
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 32px 20px;
        }

        .login-card {
            width: min(1024px, 100%);
            min-height: 630px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(390px, 1fr);
            overflow: hidden;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 30px rgb(15 23 42 / 12%);
        }

        .login-hero {
            position: relative;
            display: flex;
            align-items: flex-end;
            min-height: 630px;
            padding: 42px 32px 28px;
            color: #fff;
            /* background: linear-gradient(180deg, rgb(6 28 47 / 4%), rgb(3 17 31 / 75%)),
                url('{{ asset('assets/images/news/close-up-happy-people-working-together.jpg') }}') center / cover; */
        }

        .login-hero-content {
            position: relative;
            z-index: 1;
            max-width: 460px;
        }

        .login-hero h1 {
            margin: 0 0 18px;
            font-size: clamp(28px, 3vw, 34px);
            line-height: 1.15;
        }

        .login-hero p {
            margin: 0;
            color: #dbeafe;
            font-size: 17px;
            line-height: 1.55;
        }

        .login-form-panel {
            display: flex;
            align-items: center;
            padding: 56px 48px;
        }

        .login-form {
            width: 100%;
        }

        .login-form h2 {
            margin: 0 0 42px;
            color: var(--ink);
            font-size: 32px;
            line-height: 1;
        }

        .field {
            margin-bottom: 25px;
        }

        .field label {
            display: block;
            margin-bottom: 9px;
            color: #0f172a;
            font-size: 14px;
            font-weight: 600;
        }

        .field input {
            width: 100%;
            height: 41px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--ink);
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .field input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgb(33 97 245 / 12%);
        }

        .field input::placeholder {
            color: #94a3b8;
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 42px;
        }

        .toggle-password {
            position: absolute;
            right: 11px;
            bottom: 9px;
            padding: 0;
            border: 0;
            color: #94a3b8;
            background: transparent;
            cursor: pointer;
            font-size: 16px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: -2px 0 25px;
            color: #27456f;
            font-size: 14px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .remember input {
            width: 18px;
            height: 18px;
            accent-color: var(--blue);
        }

        a {
            color: #164ed1;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .submit-button {
            width: 100%;
            height: 38px;
            border: 0;
            border-radius: 6px;
            color: #fff;
            background: var(--blue);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .submit-button:hover {
            background: #164ed1;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 41px 0;
            color: #0f172a;
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .google-button {
            width: 100%;
            height: 39px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: #0f172a;
            background: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .google-icon {
            margin-right: 10px;
            color: #4285f4;
            font-weight: 800;
        }

        .signup {
            margin: 25px 0 0;
            text-align: center;
            color: #0f172a;
            font-size: 14px;
        }

        .error {
            margin: -14px 0 18px;
            color: #b91c1c;
            font-size: 13px;
        }

        @media (max-width: 760px) {
            .login-shell {
                padding: 0;
            }

            .login-card {
                min-height: 100vh;
                grid-template-columns: 1fr;
                border-radius: 0;
            }

            .login-hero {
                min-height: 270px;
                padding: 30px 24px;
            }

            .login-hero p {
                font-size: 15px;
            }

            .login-form-panel {
                padding: 38px 24px;
            }

            .login-form h2 {
                margin-bottom: 32px;
            }
        }
    </style>
</head>

<body>
    @yield('content')
</body>

</html>