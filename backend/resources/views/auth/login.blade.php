<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in — {{ config('app.name', 'Natanahabesha') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/login.js'])
    <style>
        :root {
            --bg-deep: #0c0a09;
            --bg-card: #141210;
            --accent: #d4a853;
            --accent-muted: #b8923f;
            --text: #faf9f7;
            --text-muted: #a8a29e;
            --border: rgba(212, 168, 83, 0.25);
        }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background: var(--bg-deep);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(ellipse 70% 40% at 80% 20%, rgba(212, 168, 83, 0.1), transparent),
                radial-gradient(ellipse 50% 30% at 20% 80%, rgba(184, 146, 63, 0.06), transparent);
            pointer-events: none;
            z-index: 0;
        }
        .login-wrap {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(212, 168, 83, 0.05);
        }
        .login-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .login-subtitle {
            font-size: 0.9375rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }
        .login-form label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .login-form input[type="email"],
        .login-form input[type="password"] {
            width: 100%;
            padding: 0.875rem 1.125rem;
            font-size: 1rem;
            background: var(--bg-deep);
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            color: var(--text);
            margin-bottom: 1.25rem;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
        }
        .login-form input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(212, 168, 83, 0.15);
        }
        .login-form input::placeholder {
            color: var(--text-muted);
            opacity: 0.7;
        }
        .login-remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        .login-remember input {
            width: 1rem;
            height: 1rem;
            accent-color: var(--accent);
        }
        .login-btn {
            width: 100%;
            padding: 0.875rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-muted) 100%);
            color: var(--bg-deep);
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(212, 168, 83, 0.4);
        }
        .login-btn:active {
            transform: translateY(0);
        }
        .login-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        .login-errors {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            color: #fca5a5;
        }
        .login-link {
            margin-top: 1.5rem;
            text-align: center;
        }
        .login-link a {
            font-size: 0.875rem;
            color: var(--accent);
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .login-back {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
        }
        .login-back a {
            font-size: 0.875rem;
            color: var(--text-muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
        }
        .login-back a:hover {
            color: var(--accent);
        }
        .login-orb {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(212, 168, 83, 0.08), transparent 60%);
            pointer-events: none;
            top: 20%;
            right: -80px;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="login-orb login-orb-animate" aria-hidden="true"></div>

    <a href="{{ url('/') }}" class="login-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
        </svg>
        Back
    </a>

    <main class="login-wrap">
        <div class="login-card login-card-animate">
            <h1 class="login-title login-title-animate">Welcome back</h1>
            <p class="login-subtitle login-subtitle-animate">Sign in to your account</p>

            @if ($errors->any())
                <div class="login-errors">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="login-form">
                @csrf
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com">

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">

                <label class="login-remember">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>

                <button type="submit" class="login-btn login-btn-animate">Log in</button>
            </form>

            <div class="login-link">
                <a href="{{ url('/admin/login') }}">Admin panel login</a>
            </div>
        </div>
    </main>
</body>
</html>
