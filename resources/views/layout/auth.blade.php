<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Anuj Films | Studio Portal')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&family=Josefin+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-deep: #07021d;
            --bg-card: rgba(16, 10, 48, 0.84);
            --cyan: #00bfe7;
            --violet: #6f42c1;
            --border: rgba(0, 191, 231, 0.22);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Josefin Sans', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(0, 191, 231, 0.16), transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(111, 66, 193, 0.24), transparent 45%),
                linear-gradient(135deg, #07021d 0%, #100028 55%, #090320 100%);
            color: #ffffff;
            overflow-x: hidden;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }

        .auth-shell {
            width: 940px;
            max-width: 100%;
            display: grid;
            grid-template-columns: 1fr 1.12fr;
            border-radius: 24px;
            background: var(--bg-card);
            backdrop-filter: blur(22px);
            border: 1px solid var(--border);
            box-shadow:
                0 25px 70px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(0, 191, 231, 0.08);
            overflow: hidden;
            position: relative;
        }

        .auth-shell::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--cyan), var(--violet), var(--cyan));
        }

        .auth-brand {
            padding: 44px 36px;
            background:
                linear-gradient(160deg, rgba(0, 191, 231, 0.10), rgba(111, 66, 193, 0.14)),
                rgba(10, 4, 34, 0.72);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: var(--cyan);
            background: rgba(0, 191, 231, 0.10);
            border: 1px solid rgba(0, 191, 231, 0.28);
            width: fit-content;
            margin-bottom: 22px;
        }

        .brand-title {
            font-family: 'Play', sans-serif;
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #ffffff;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 8px;
        }

        .brand-title:hover {
            color: var(--cyan);
            text-decoration: none;
        }

        .brand-line {
            width: 72px;
            height: 3px;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--cyan), var(--violet));
            margin-bottom: 18px;
        }

        .brand-desc {
            color: #c7d2fe;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 26px;
        }

        .brand-features {
            list-style: none;
            padding: 0;
            margin: 0 0 28px;
        }

        .brand-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e2e8f0;
            font-size: 14px;
            margin-bottom: 13px;
        }

        .brand-features .feat-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 191, 231, 0.14);
            color: var(--cyan);
            font-size: 15px;
            flex-shrink: 0;
        }

        .back-site-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            width: fit-content;
            transition: all 0.25s;
        }

        .back-site-btn:hover {
            color: #ffffff;
            border-color: var(--cyan);
            background: rgba(0, 191, 231, 0.12);
            text-decoration: none;
        }

        .auth-panel {
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .panel-title {
            font-family: 'Play', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .panel-subtitle {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 26px;
        }

        .field-label {
            display: block;
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            letter-spacing: 0.4px;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 16px;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 17px;
            pointer-events: none;
            transition: color 0.2s;
        }

        .form-control-studio {
            width: 100%;
            height: 50px;
            padding: 0 44px 0 44px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.25s;
        }

        .form-control-studio::placeholder {
            color: #64748b;
        }

        select.form-control-studio option {
            background: #100834;
            color: #ffffff;
        }

        .form-control-studio:focus {
            outline: none;
            background: rgba(0, 191, 231, 0.06);
            border-color: var(--cyan);
            box-shadow: 0 0 0 3px rgba(0, 191, 231, 0.15);
        }

        .input-wrap:focus-within .input-icon {
            color: var(--cyan);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--cyan);
        }

        .btn-studio {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--cyan), var(--violet));
            color: #ffffff;
            font-family: 'Play', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-studio:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(0, 191, 231, 0.28);
        }

        .studio-alert {
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 13.5px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .studio-alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.45);
            color: #fecaca;
        }

        .studio-alert-success {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.45);
            color: #bbf7d0;
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #94a3b8;
        }

        .auth-footer-link a {
            color: var(--cyan);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer-link a:hover {
            color: #ffffff;
        }

        .strength-bar {
            height: 5px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            overflow: hidden;
            margin-top: -8px;
            margin-bottom: 8px;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.25s ease, background-color 0.25s ease;
        }

        .valid {
            color: #4ade80;
        }

        .invalid {
            color: #fca5a5;
        }

        @media (max-width: 820px) {
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .auth-brand {
                padding: 28px 26px;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }

            .brand-features,
            .brand-desc {
                display: none;
            }

            .auth-panel {
                padding: 30px 26px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        @yield('content')
    </div>
</body>

</html>
