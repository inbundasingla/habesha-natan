@extends('layouts.scan')

@section('title', 'Scan')

@push('head')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        .scan-container { min-height: 100dvh; }
        #reader { border: none !important; }
        #reader__scan_region { background: #0f172a !important; }
    </style>
@endpush

@section('content')
    <div class="scan-container flex flex-col">
        <header class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-semibold text-[var(--scan-text)]">Scan Product</h1>
            <a href="{{ route('logout') }}" class="text-sm text-[var(--scan-muted)] hover:text-[var(--scan-text)] min-h-[44px] min-w-[44px] inline-flex items-center justify-center"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </header>

        @if (session('success'))
            <div class="toast-success mb-4 rounded-xl bg-emerald-900/70 border border-emerald-600/40 p-4 text-emerald-100 text-sm shadow-xl shadow-emerald-900/30 flex items-center gap-3">
                <span class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-500/30 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-xl bg-red-900/50 border border-red-700/50 p-4 text-red-200 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($product)
            <div class="flex-1 rounded-2xl bg-[var(--scan-card)] p-6 space-y-6 border border-slate-700/50 shadow-xl shadow-black/20 product-card-reveal">
                <div>
                    <p class="text-[var(--scan-muted)] text-xs uppercase tracking-widest font-medium">Product</p>
                    <p class="text-2xl font-bold text-[var(--scan-text)] mt-1">{{ $product->name }}</p>
                    <p class="text-[var(--scan-muted)] text-sm mt-1">SKU: {{ $product->sku }}</p>
                </div>
                <div class="flex items-center gap-3 py-3 px-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                    <span class="text-3xl font-bold text-emerald-400 tabular-nums">Stock: {{ $product->stock_quantity }}</span>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <a href="{{ route('scan.index') }}" class="btn-scan flex items-center justify-center rounded-xl bg-[var(--scan-card-hover)] hover:bg-slate-500 font-medium text-[var(--scan-text)] border border-slate-600/50">
                        Scan Another
                    </a>
                    <a href="{{ route('scan.sell', $product) }}" class="btn-scan flex items-center justify-center rounded-xl bg-[var(--scan-sell)] hover:bg-[var(--scan-sell-hover)] font-medium text-white shadow-lg shadow-red-500/20">
                        Sell
                    </a>
                    <a href="{{ route('scan.restock', $product) }}" class="btn-scan col-span-2 flex items-center justify-center rounded-xl bg-[var(--scan-restock)] hover:bg-[var(--scan-restock-hover)] font-medium text-white shadow-lg shadow-emerald-500/20">
                        Restock
                    </a>
                </div>
            </div>
        @else
            <div id="reader-wrap" class="flex-1 relative rounded-2xl overflow-hidden bg-slate-950">
                <div id="reader" class="absolute inset-4 rounded-xl overflow-hidden"></div>
                <div id="scan-frame" class="scan-frame" aria-hidden="true"></div>
                <div id="scan-flash" class="absolute inset-0 rounded-2xl opacity-0 pointer-events-none flex items-center justify-center" aria-hidden="true">
                    <svg class="w-20 h-20 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <p class="text-center text-[var(--scan-muted)] text-sm mt-4 font-medium">Point camera at product QR code or barcode</p>
            @if (request()->has('p') || request()->has('ean'))
                <p class="text-center text-amber-400 text-sm mt-2 font-medium">Product not found. Scan a valid QR code or barcode, or try again.</p>
            @endif
        @endif
    </div>

    @if (! $product)
        @push('scripts')
        <script>
            const reader = new Html5Qrcode('reader');
            const scanUrl = '{{ route('scan.index') }}';
            const flashEl = document.getElementById('scan-flash');
            let found = false;

            reader.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                (decodedText) => {
                    if (found) return;
                    let target = null;
                    try {
                        const url = new URL(decodedText);
                        const p = url.searchParams.get('p') || url.pathname.split('/').pop();
                        if (p) target = { type: 'p', value: p };
                    } catch {}
                    if (!target && /^\d{8,14}$/.test(decodedText)) {
                        target = { type: 'ean', value: decodedText };
                    }
                    if (!target) {
                        const num = decodedText.replace(/\D/g, '');
                        if (num) target = { type: 'p', value: num };
                    }
                    if (target) {
                        found = true;
                        reader.stop();
                        flashEl.classList.add('scan-found-flash');
                        flashEl.classList.remove('opacity-0');
                        setTimeout(() => {
                            window.location.href = scanUrl + '?' + target.type + '=' + encodeURIComponent(target.value);
                        }, 400);
                    }
                },
                () => {}
            ).catch(() => {
                document.getElementById('reader-wrap').innerHTML = '<div class="absolute inset-0 flex items-center justify-center p-8"><p class="text-center text-slate-400">Camera access required. Allow camera permission and refresh.</p></div>';
            });
        </script>
        @endpush
    @endif
@endsection
