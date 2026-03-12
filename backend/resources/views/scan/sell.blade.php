@extends('layouts.scan')

@section('title', 'Sell ' . $product->name)

@push('head')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('sell-form');
    const qtyInput = document.getElementById('quantity');
    const confirmBtn = document.getElementById('confirm-btn');
    const previewEl = document.getElementById('preview');
    const stock = {{ $product->stock_quantity }};

    function updatePreview() {
        const qty = parseInt(qtyInput.value, 10) || 0;
        if (qty <= 0) {
            previewEl.classList.add('hidden');
            return;
        }
        const newStock = stock - qty;
        previewEl.classList.remove('hidden');
        previewEl.querySelector('[data-prev]').textContent = stock;
        previewEl.querySelector('[data-new]').textContent = newStock;
        previewEl.querySelector('[data-qty]').textContent = qty;
    }

    qtyInput.addEventListener('input', updatePreview);
    qtyInput.addEventListener('change', updatePreview);
    updatePreview();

    form.addEventListener('submit', function() {
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<span class="spinner inline-block align-middle"></span> Processing...';
    });
});
</script>
@endpush

@section('content')
    <header class="mb-4">
        <a href="{{ route('scan.index') }}" class="text-[var(--scan-muted)] hover:text-[var(--scan-text)] text-sm min-h-[44px] inline-flex items-center">← Back to Scan</a>
    </header>
    <div class="flex-1 rounded-2xl bg-[var(--scan-card)] p-6 space-y-6 border border-slate-700/50 shadow-xl shadow-black/20">
        <div>
            <p class="text-[var(--scan-muted)] text-sm uppercase tracking-wide">Sell</p>
            <p class="text-2xl font-bold text-[var(--scan-text)] mt-1">{{ $product->name }}</p>
            <p class="text-emerald-400 text-lg mt-2 font-medium">Stock: {{ $product->stock_quantity }}</p>
        </div>
        <form id="sell-form" method="POST" action="{{ route('scan.sell.store', $product) }}" class="space-y-4">
            @csrf
            @if ($errors->any())
                <div class="rounded-xl bg-red-900/50 border border-red-700/50 p-4 text-red-200 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif
            <div>
                <label for="quantity" class="block text-sm text-[var(--scan-muted)] mb-2 font-medium">Quantity</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" @if(!auth()->user()?->isAdmin()) max="{{ $product->stock_quantity }}" @endif
                       class="w-full rounded-xl bg-slate-800 border border-slate-600 text-[var(--scan-text)] text-2xl p-4 text-center focus:border-[var(--scan-accent)] focus:ring-1 focus:ring-[var(--scan-accent)]"
                       required autofocus inputmode="numeric">
                @if(auth()->user()?->isAdmin() && $product->stock_quantity < 10)
                    <p class="text-amber-400 text-xs mt-1">Admin: You can override and record as adjustment if quantity exceeds stock.</p>
                @endif
            </div>
            <div id="preview" class="hidden rounded-xl bg-slate-800/80 p-4 text-sm text-[var(--scan-muted)] border border-slate-600/50">
                <p class="font-medium text-[var(--scan-text)]">Confirmation</p>
                <p class="mt-1">Sell <span data-qty class="font-semibold text-white">0</span> unit(s). Stock: <span data-prev class="font-medium">0</span> → <span data-new class="font-medium text-emerald-400">0</span></p>
            </div>
            <button type="submit" id="confirm-btn" class="btn-scan w-full rounded-xl bg-[var(--scan-sell)] hover:bg-[var(--scan-sell-hover)] font-medium text-white shadow-lg shadow-red-500/20">
                Confirm Sale
            </button>
        </form>
    </div>
@endsection
