<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Natanahabesha') }} — Inventory</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/welcome.js'])
    <style>
        :root {
            --bg-deep: #080706;
            --bg-card: #0f0d0b;
            --accent: #d4a853;
            --accent-muted: #b8923f;
            --accent-glow: rgba(212, 168, 83, 0.25);
            --text: #faf9f7;
            --text-muted: #a8a29e;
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
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(212, 168, 83, 0.15), transparent),
                radial-gradient(ellipse 60% 40% at 100% 50%, rgba(184, 146, 63, 0.08), transparent),
                radial-gradient(ellipse 50% 30% at 0% 80%, rgba(212, 168, 83, 0.06), transparent);
            pointer-events: none;
            z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 1;
        }
        .welcome-hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }
        .welcome-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.75rem, 9vw, 5.5rem);
            font-weight: 600;
            letter-spacing: 0.04em;
            line-height: 1.05;
            text-align: center;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #faf9f7 0%, #d4a853 50%, #faf9f7 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .welcome-title span {
            display: inline-block;
        }
        .welcome-subtitle {
            font-size: 1.125rem;
            color: var(--text-muted);
            max-width: 28rem;
            text-align: center;
            margin-bottom: 2.5rem;
            line-height: 1.7;
            letter-spacing: 0.01em;
        }
        .welcome-cta-group {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }
        .welcome-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            font-size: 0.9375rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s, color 0.2s;
        }
        .welcome-cta:hover {
            transform: translateY(-3px) scale(1.02);
        }
        .welcome-cta:active {
            transform: translateY(-1px) scale(0.99);
        }
        .welcome-cta-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-muted) 100%);
            color: var(--bg-deep);
            border: none;
            box-shadow: 0 4px 20px var(--accent-glow);
        }
        .welcome-cta-primary:hover {
            box-shadow: 0 12px 32px rgba(212, 168, 83, 0.4);
        }
        .welcome-cta-secondary {
            background: rgba(212, 168, 83, 0.06);
            color: var(--text);
            border: 1px solid rgba(212, 168, 83, 0.3);
            backdrop-filter: blur(8px);
        }
        .welcome-cta-secondary:hover {
            border-color: var(--accent);
            background: rgba(212, 168, 83, 0.12);
            box-shadow: 0 0 24px rgba(212, 168, 83, 0.12);
        }
        .welcome-orb {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(212, 168, 83, 0.12), transparent 55%);
            pointer-events: none;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }
        .welcome-line {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            width: 140px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-muted), transparent);
            border-radius: 1px;
        }
        .welcome-nav {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
        }
        .welcome-nav a {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: color 0.2s, background 0.2s, transform 0.2s;
        }
        .welcome-nav a:hover {
            color: var(--accent);
            background: rgba(212, 168, 83, 0.08);
            transform: translateX(2px);
        }
    </style>
</head>
<body>
    @if (Route::has('login'))
        <nav class="welcome-nav">
            @auth
                <a href="{{ url('/scan') }}">Scan</a>
                <a href="{{ url('/admin') }}">Admin</a>
            @else
                <a href="{{ route('login') }}">Log in</a>
            @endauth
        </nav>
    @endif

    <main class="welcome-hero">
        <div class="welcome-orb" aria-hidden="true"></div>

        <h1 class="welcome-title">
            @foreach (str_split('Natanahabesha') as $char)
                <span>{{ $char }}</span>
            @endforeach
        </h1>

        <p class="welcome-subtitle">
            Cosmetics inventory made simple. Scan, sell, restock — all in one place.
        </p>

        <div class="welcome-cta-group">
            @auth
                <a href="{{ url('/scan') }}" class="welcome-cta welcome-cta-primary">
                    Open Scan
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
                <a href="{{ url('/admin') }}" class="welcome-cta welcome-cta-secondary">Admin Panel</a>
            @else
                <a href="{{ route('login') }}" class="welcome-cta welcome-cta-primary">
                    Log in
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            @endauth
        </div>

        <div class="welcome-line" aria-hidden="true"></div>
    </main>
</body>
</html>
