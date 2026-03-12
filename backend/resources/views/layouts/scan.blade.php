<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="theme-color" content="#0f172a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <title>@yield('title', 'Scan') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --scan-bg: #0a0e17;
            --scan-card: #151b28;
            --scan-card-hover: #1e2738;
            --scan-text: #f1f5f9;
            --scan-muted: #94a3b8;
            --scan-accent: #d4a853;
            --scan-sell: #e11d48;
            --scan-sell-hover: #f43f5e;
            --scan-restock: #059669;
            --scan-restock-hover: #10b981;
            --touch-min: 48px;
        }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background: var(--scan-bg);
            color: var(--scan-text);
        }
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.02'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }
        .btn-scan {
            min-height: var(--touch-min);
            min-width: var(--touch-min);
            font-size: 1.125rem;
            font-weight: 500;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.2s, box-shadow 0.2s;
        }
        .btn-scan:active {
            transform: scale(0.97);
        }
        .btn-scan:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .btn-scan:hover:not(:disabled) {
            transform: translateY(-1px);
        }
        .toast-success {
            animation: toast-in 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        @keyframes toast-in {
            from { opacity: 0; transform: translateY(-12px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .spinner {
            width: 1.25em;
            height: 1.25em;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .scan-frame {
            position: absolute;
            inset: 1rem;
            pointer-events: none;
            border: 2px solid rgba(212, 168, 83, 0.5);
            border-radius: 1rem;
            animation: frame-pulse 2s ease-in-out infinite;
        }
        .scan-frame::before,
        .scan-frame::after {
            content: '';
            position: absolute;
            width: 24px;
            height: 24px;
            border-color: var(--scan-accent);
            border-style: solid;
            border-width: 0 0 3px 3px;
        }
        .scan-frame::before {
            top: 8px;
            left: 8px;
        }
        .scan-frame::after {
            bottom: 8px;
            right: 8px;
            border-width: 3px 3px 0 0;
        }
        @keyframes frame-pulse {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }
        .product-card-reveal > * {
            animation: card-reveal 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) backwards;
        }
        .product-card-reveal > *:nth-child(1) { animation-delay: 0.05s; }
        .product-card-reveal > *:nth-child(2) { animation-delay: 0.1s; }
        .product-card-reveal > *:nth-child(3) { animation-delay: 0.15s; }
        .product-card-reveal > *:nth-child(4) { animation-delay: 0.2s; }
        .product-card-reveal > *:nth-child(5) { animation-delay: 0.25s; }
        .product-card-reveal > *:nth-child(6) { animation-delay: 0.3s; }
        @keyframes card-reveal {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .scan-found-flash {
            animation: found-flash 0.6s ease-out forwards;
        }
        @keyframes found-flash {
            0% { opacity: 0; }
            20% { opacity: 1; background: rgba(16, 185, 129, 0.9); }
            100% { opacity: 1; background: rgba(16, 185, 129, 0.95); }
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col p-4 pb-safe">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
