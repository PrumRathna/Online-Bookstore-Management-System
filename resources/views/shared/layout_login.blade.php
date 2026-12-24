<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Account') | {{ config('app.name', 'Laravel') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f4f7fb;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 28px;
            place-items: center;
            background:
                radial-gradient(ellipse at 12% 8%, rgb(37 99 235 / 8%), transparent 35%),
                #f4f7fb;
        }

        a {
            color: #2457c5;
            font-weight: 600;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        button,
        input {
            font: inherit;
        }

        .auth-card {
            display: grid;
            width: min(960px, 100%);
            min-height: 570px;
            overflow: hidden;
            grid-template-columns: 0.9fr 1.1fr;
            border: 1px solid #e5eaf2;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 70px rgb(31 48 79 / 12%);
        }

        .auth-aside {
            display: flex;
            min-height: 100%;
            flex-direction: column;
            justify-content: space-between;
            padding: 42px;
            color: #fff;
            background:
                radial-gradient(circle at 85% 12%, rgb(125 211 252 / 25%), transparent 32%),
                linear-gradient(145deg, #172c54, #2457a7 68%, #3472c9);
        }

        .brand {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 11px;
            color: #fff;
            font-size: 15px;
            font-weight: 750;
            letter-spacing: .02em;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 1px solid rgb(255 255 255 / 35%);
            border-radius: 11px;
            background: rgb(255 255 255 / 12%);
        }

        .aside-copy {
            max-width: 360px;
            padding-bottom: 14px;
        }

        .aside-copy h1 {
            margin: 0 0 14px;
            font-size: clamp(30px, 4vw, 42px);
            letter-spacing: -.04em;
            line-height: 1.12;
        }

        .aside-copy p {
            margin: 0;
            color: #d7e5ff;
            font-size: 15px;
            line-height: 1.7;
        }

        .aside-foot {
            color: #c6d8f4;
            font-size: 12px;
        }

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 54px clamp(28px, 6vw, 72px);
        }

        .auth-form {
            width: min(100%, 390px);
        }

        .auth-form h2 {
            margin: 0 0 8px;
            font-size: 29px;
            letter-spacing: -.035em;
        }

        .auth-intro {
            margin: 0 0 30px;
            color: #68758a;
            font-size: 14px;
            line-height: 1.6;
        }

        .field {
            margin-bottom: 19px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #29364a;
            font-size: 13px;
            font-weight: 650;
        }

        .field input {
            width: 100%;
            min-height: 46px;
            padding: 0 13px;
            border: 1px solid #d7dfeb;
            border-radius: 9px;
            outline: none;
            color: #172033;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }

        .field input:focus {
            border-color: #4c7de0;
            box-shadow: 0 0 0 3px rgb(76 125 224 / 14%);
        }

        .field input::placeholder {
            color: #9aa6b8;
        }

        .password-input {
            position: relative;
        }

        .password-input input {
            padding-right: 56px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            padding: 4px;
            border: 0;
            color: #52617a;
            background: transparent;
            cursor: pointer;
            font-size: 12px;
            font-weight: 650;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 2px 0 22px;
            font-size: 13px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #52617a;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #2457c5;
        }

        .submit-button {
            width: 100%;
            min-height: 47px;
            border: 0;
            border-radius: 9px;
            color: #fff;
            background: #2457c5;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: background .15s, transform .15s;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            background: #1948aa;
        }

        .auth-footer {
            margin: 24px 0 0;
            color: #68758a;
            font-size: 13px;
            text-align: center;
        }

        .auth-message {
            margin: 0 0 19px;
            padding: 11px 13px;
            border: 1px solid #c9e8d5;
            border-radius: 8px;
            color: #17643a;
            background: #effaf3;
            font-size: 13px;
            line-height: 1.5;
        }

        .auth-error {
            margin: 0 0 19px;
            padding: 11px 13px;
            border: 1px solid #f2caca;
            border-radius: 8px;
            color: #a12b2b;
            background: #fff5f5;
            font-size: 13px;
            line-height: 1.5;
        }

        .field-error {
            margin-top: 6px;
            color: #a12b2b;
            font-size: 12px;
        }

        .text-button {
            padding: 0;
            border: 0;
            color: #2457c5;
            background: transparent;
            cursor: pointer;
            font: inherit;
            font-weight: 650;
        }

        @media (max-width: 720px) {
            body {
                padding: 0;
                background: #fff;
            }

            .auth-card {
                min-height: 100vh;
                grid-template-columns: 1fr;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .auth-aside {
                min-height: 230px;
                padding: 25px 26px;
            }

            .aside-copy {
                padding: 35px 0 4px;
            }

            .aside-copy h1 {
                font-size: 29px;
            }

            .aside-copy p,
            .aside-foot {
                display: none;
            }

            .auth-panel {
                align-items: flex-start;
                padding: 34px 26px 42px;
            }
        }
    </style>
</head>

<body>
    @yield('content')
</body>

</html>
