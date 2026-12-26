<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'Account') | {{ config('app.name', 'Bookstore') }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0f1324;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * {
            box-sizing: border-box;
        }

        body {
            position: relative;
            display: flex;
            min-height: 100vh;
            margin: 0;
            padding: 40px 24px 28px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            background:
                radial-gradient(circle at 12% 18%, rgb(105 118 248 / 90%), transparent 46%),
                radial-gradient(circle at 86% 24%, rgb(138 152 255 / 92%), transparent 48%),
                radial-gradient(circle at 52% 90%, rgb(125 140 255 / 88%), transparent 52%),
                linear-gradient(135deg, #7484f8 0%, #99a6ff 52%, #b0baff 100%);
        }

        a {
            color: #0f1324;
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        button,
        input {
            font: inherit;
        }

        .auth-stage {
            position: relative;
            width: min(860px, 100%);
            margin: auto 0;
            z-index: 1;
        }

        /* Floating 3D geometric accents matching the glass card aesthetic */
        .shape {
            position: absolute;
            pointer-events: none;
            z-index: 0;
        }

        .shape-cube {
            top: -54px;
            right: -34px;
            width: 118px;
            height: 118px;
            border-radius: 22px;
            background: linear-gradient(145deg, #3b63ff 0%, #1d3be0 62%, #1325a6 100%);
            box-shadow:
                inset 12px 12px 24px rgb(130 165 255 / 45%),
                inset -12px -14px 26px rgb(10 20 110 / 45%),
                0 26px 48px rgb(24 41 160 / 35%);
            transform: rotate(-18deg) skew(8deg, -4deg);
            z-index: 2;
        }

        .shape-cross {
            top: -28px;
            right: -82px;
            width: 82px;
            height: 82px;
            opacity: .72;
            filter: drop-shadow(0 18px 24px rgb(40 52 140 / 22%));
        }

        .shape-cross::before,
        .shape-cross::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 24px;
            height: 78px;
            border-radius: 999px;
            background: linear-gradient(180deg, #dde3ff 0%, #99a5d8 100%);
            transform: translate(-50%, -50%) rotate(22deg);
        }

        .shape-cross::after {
            transform: translate(-50%, -50%) rotate(112deg);
        }

        .shape-ring {
            bottom: -44px;
            left: -58px;
            width: 112px;
            height: 112px;
            border: 24px solid #3558f7;
            border-radius: 50%;
            box-shadow:
                inset 0 8px 14px rgb(130 160 255 / 55%),
                inset 0 -10px 16px rgb(18 32 135 / 45%),
                0 24px 36px rgb(28 45 160 / 32%);
            transform: rotateX(48deg) rotateZ(-22deg);
            z-index: 2;
        }

        .shape-sphere {
            right: -52px;
            bottom: 42px;
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 28%, #474d68 0%, #14182a 55%, #070912 100%);
            box-shadow: 0 20px 30px rgb(10 14 35 / 32%);
        }

        .shape-capsule {
            right: -24px;
            bottom: -48px;
            width: 110px;
            height: 44px;
            border-radius: 999px;
            background: radial-gradient(circle at 35% 30%, #4b506b 0%, #111526 65%, #070912 100%);
            transform: rotate(34deg);
            filter: blur(2px);
            opacity: .9;
        }

        .shape-stick {
            bottom: -74px;
            right: 118px;
            width: 18px;
            height: 92px;
            border-radius: 999px;
            background: linear-gradient(180deg, #5677ff 0%, #1e3ce0 100%);
            transform: rotate(22deg);
            box-shadow: 0 18px 28px rgb(28 45 160 / 28%);
        }

        /* Glass card (new login & register layout) */
        .glass-card {
            position: relative;
            z-index: 1;
            width: 100%;
            padding: 46px 52px 50px;
            border: 1.5px solid rgb(255 255 255 / 42%);
            border-radius: 16px;
            background: linear-gradient(135deg, rgb(225 231 255 / 52%), rgb(198 208 255 / 34%));
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow:
                0 28px 70px rgb(38 52 150 / 20%),
                inset 0 1px 0 rgb(255 255 255 / 60%);
        }

        .glass-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .glass-title {
            margin: 0;
            color: #0b0e1f;
            font-size: clamp(28px, 4vw, 34px);
            font-weight: 800;
            letter-spacing: -.03em;
        }

        .glass-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #161b33;
            font-size: 13px;
            font-weight: 700;
        }

        .glass-brand-dot {
            display: grid;
            width: 28px;
            height: 28px;
            place-items: center;
            border-radius: 8px;
            color: #fff;
            background: #0b0e1f;
            font-size: 13px;
            font-weight: 800;
        }

        .glass-grid {
            display: grid;
            align-items: center;
            gap: 40px;
            grid-template-columns: 1.15fr 0.85fr;
        }

        .pill-fields {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .pill-input-wrap {
            position: relative;
        }

        .pill-input {
            width: 100%;
            height: 48px;
            padding: 0 22px;
            border: 1px solid rgb(255 255 255 / 70%);
            border-radius: 999px;
            outline: none;
            color: #15192e;
            background: rgb(246 247 252 / 94%);
            font-size: 14px;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }

        .pill-input::placeholder {
            color: #8b90a3;
        }

        .pill-input:focus {
            border-color: #3558f7;
            background: #fff;
            box-shadow: 0 0 0 3px rgb(53 88 247 / 20%);
        }

        .pill-input-wrap .pill-input.has-toggle {
            padding-right: 68px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 18px;
            transform: translateY(-50%);
            padding: 4px 6px;
            border: 0;
            color: #4f5774;
            background: transparent;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .glass-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 2px 6px 0;
            font-size: 13px;
            color: #252b48;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            accent-color: #0b0e1f;
        }

        .glass-actions {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .glass-submit {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 999px;
            color: #fff;
            background: #080a18;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: transform .15s, background .15s, box-shadow .15s;
            box-shadow: 0 12px 26px rgb(8 10 24 / 24%);
        }

        .glass-submit:hover {
            background: #171c36;
            transform: translateY(-1px);
        }

        .glass-switch {
            margin: 2px 0 0;
            color: #222845;
            font-size: 13px;
            text-align: center;
        }

        .glass-or {
            margin: 4px 0;
            color: #1f2440;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
        }

        .social-pill {
            display: inline-flex;
            width: 100%;
            height: 42px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 0 18px;
            border: 1.25px solid rgb(20 26 52 / 55%);
            border-radius: 999px;
            color: #15192e;
            background: rgb(255 255 255 / 14%);
            font-size: 13px;
            font-weight: 600;
            cursor: not-allowed;
            opacity: .88;
        }

        .auth-message {
            margin: 0 0 18px;
            padding: 11px 16px;
            border: 1px solid rgb(23 100 58 / 28%);
            border-radius: 14px;
            color: #0e4f2c;
            background: rgb(235 252 242 / 86%);
            font-size: 13px;
            line-height: 1.5;
        }

        .auth-error {
            margin: 0 0 18px;
            padding: 11px 16px;
            border: 1px solid rgb(161 43 43 / 28%);
            border-radius: 14px;
            color: #8f1f1f;
            background: rgb(255 242 242 / 90%);
            font-size: 13px;
            line-height: 1.5;
        }

        .field-error {
            margin: 6px 0 0 14px;
            color: #8f1f1f;
            font-size: 12px;
            font-weight: 600;
        }

        .text-button {
            padding: 0;
            border: 0;
            color: #0b0e1f;
            background: transparent;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        /* Keep verify-email / forgot / reset pages matching the glass theme */
        .auth-card {
            position: relative;
            z-index: 1;
            display: grid;
            width: min(860px, 100%);
            min-height: 460px;
            overflow: hidden;
            grid-template-columns: 0.9fr 1.1fr;
            border: 1.5px solid rgb(255 255 255 / 42%);
            border-radius: 18px;
            background: linear-gradient(135deg, rgb(225 231 255 / 60%), rgb(202 212 255 / 40%));
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 28px 70px rgb(38 52 150 / 22%);
        }

        .auth-aside {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 38px;
            color: #fff;
            background: linear-gradient(155deg, #1b2a78, #2f4be0 65%, #4d6cff);
        }

        .brand {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 750;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border: 1px solid rgb(255 255 255 / 35%);
            border-radius: 10px;
            background: rgb(255 255 255 / 14%);
        }

        .aside-copy h1 {
            margin: 0 0 12px;
            font-size: clamp(26px, 3.4vw, 34px);
            line-height: 1.15;
        }

        .aside-copy p {
            margin: 0;
            color: #dfe6ff;
            font-size: 14px;
            line-height: 1.65;
        }

        .aside-foot {
            color: #c8d5ff;
            font-size: 12px;
        }

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 42px clamp(24px, 5vw, 52px);
        }

        .auth-form {
            width: min(100%, 360px);
        }

        .auth-form h2 {
            margin: 0 0 8px;
            color: #0b0e1f;
            font-size: 26px;
        }

        .auth-intro {
            margin: 0 0 24px;
            color: #2c3354;
            font-size: 14px;
            line-height: 1.55;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            margin: 0 0 7px 10px;
            color: #161b33;
            font-size: 13px;
            font-weight: 700;
        }

        .field input {
            width: 100%;
            height: 46px;
            padding: 0 20px;
            border: 1px solid rgb(255 255 255 / 72%);
            border-radius: 999px;
            outline: none;
            color: #15192e;
            background: rgb(246 247 252 / 94%);
        }

        .field input:focus {
            border-color: #3558f7;
            box-shadow: 0 0 0 3px rgb(53 88 247 / 20%);
        }

        .submit-button {
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 999px;
            color: #fff;
            background: #080a18;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
        }

        .submit-button:hover {
            background: #171c36;
        }

        .auth-footer {
            margin: 18px 0 0;
            color: #222845;
            font-size: 13px;
            text-align: center;
        }

        /* Owner description footer below the card */
        .owner-footer {
            position: relative;
            z-index: 1;
            width: min(860px, 100%);
            margin-top: 28px;
            padding: 16px 24px;
            border: 1px solid rgb(255 255 255 / 32%);
            border-radius: 14px;
            background: rgb(255 255 255 / 22%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #141933;
            font-size: 13px;
            line-height: 1.65;
            text-align: center;
        }

        .owner-footer strong {
            color: #080a18;
        }

        .owner-footer-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px 18px;
            margin-top: 6px;
        }

        .owner-footer-links a {
            color: #0b0e1f;
            font-weight: 600;
        }

        @media (max-width: 780px) {
            body {
                padding: 28px 16px 22px;
            }

            .glass-card {
                padding: 32px 24px;
            }

            .glass-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .shape-cross,
            .shape-sphere,
            .shape-capsule,
            .shape-stick {
                display: none;
            }

            .shape-cube {
                top: -32px;
                right: -12px;
                width: 70px;
                height: 70px;
                border-radius: 14px;
            }

            .shape-ring {
                bottom: -24px;
                left: -20px;
                width: 68px;
                height: 68px;
                border-width: 14px;
            }

            .auth-card {
                grid-template-columns: 1fr;
            }

            .auth-aside {
                padding: 26px;
            }
        }
    </style>
</head>

<body>
    @yield('content')

    <footer class="owner-footer">
        <div>
            <strong>Bookstore</strong> — Your trusted online bookstore for quality books, curated collections, and fast ordering.
        </div>
        <div class="owner-footer-links">
            <span>Email: <a href="mailto:prumrathana701@gmail.com">prumrathana701@gmail.com</a></span>
            <span>Phone: <a href="tel:+85500000000">+855 00 000 000</a></span>
            <span>Developed by <strong>Prum Rathna</strong></span>
        </div>
    </footer>
</body>

</html>
