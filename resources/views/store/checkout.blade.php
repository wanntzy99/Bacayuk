@extends('layouts.app')

@section('title', 'Checkout & Pengiriman — BacaYuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Checkout Pesanan</h1>
        <p class="text-sm text-stone-500">Lengkapi alamat pengiriman, pilih kurir & simulasi ongkir, gunakan kode promo, dan pilih bank tujuan transfer.</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf

        {{-- Left Column: Shipping, Promo, Bank --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Address --}}
            <section class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
                <h2 class="text-lg font-bold text-stone-900">1. Alamat Penerima</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Nama Penerima</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Nomor HP / WhatsApp</label>
                        <input type="text" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Alamat Lengkap</label>
                    <textarea name="shipping_address" rows="2" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">{{ old('shipping_address', $user->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Kota / Kabupaten</label>
                        <input type="text" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Kode Pos</label>
                        <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    </div>
                </div>
            </section>

            {{-- Shipping Simulator --}}
            <section class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-stone-900">2. Simulasi Biaya Kirim</h2>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-stone-100 text-stone-700">
                        Berat Total: {{ number_format($totalWeight / 1000, 2, ',', '.') }} kg ({{ max(1, (int) ceil($totalWeight / 1000)) }} kg ditagihkan)
                    </span>
                </div>

                <div>
                    <label for="shipping_zone" class="block text-sm font-medium text-stone-700 mb-1">Wilayah Tujuan</label>
                    <select id="shipping_zone" name="shipping_zone" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        @foreach($zones as $zoneKey => $zoneData)
                            <option value="{{ $zoneKey }}" data-rate="{{ $zoneData['base_rate'] }}" {{ old('shipping_zone', 'Jabodetabek') === $zoneKey ? 'selected' : '' }}>
                                {{ $zoneData['label'] }} — Mulai Rp {{ number_format($zoneData['base_rate'], 0, ',', '.') }}/kg
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Pilih Kurir Pengiriman</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($couriers as $courierKey => $courierData)
                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-xl border border-stone-200 hover:border-emerald-500 cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="shipping_courier" value="{{ $courierKey }}" data-multiplier="{{ $courierData['multiplier'] }}"
                                        {{ old('shipping_courier', 'JNE Reguler') === $courierKey ? 'checked' : '' }}
                                        class="text-emerald-700 focus:ring-emerald-600 courier-radio">
                                    <div>
                                        <span class="font-bold text-sm text-stone-900 block">{{ $courierData['name'] }}</span>
                                        <span class="text-xs text-stone-500">Estimasi {{ $courierData['eta'] }}</span>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-emerald-700 courier-price" data-courier="{{ $courierKey }}"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Promo & Bank Transfer --}}
            <section class="bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-stone-900 mb-3">3. Kode Promo & Pembayaran</h2>

                    <label for="promo_code" class="block text-sm font-medium text-stone-700 mb-1">Kode Promo (Opsional)</label>
                    <div class="flex gap-2">
                        <input id="promo_code" type="text" name="promo_code" value="{{ old('promo_code') }}" placeholder="Contoh: BACAYUK10"
                            class="flex-1 px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-emerald-600">
                        <button type="button" id="applyPromoBtn" class="px-4 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold transition">
                            Terapkan
                        </button>
                    </div>
                    <p id="promoFeedback" class="text-xs mt-1.5 hidden"></p>

                    @if($activePromos->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mt-2.5">
                            @foreach($activePromos as $p)
                                <button type="button" onclick="selectPromo('{{ $p->code }}')" class="text-xs px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 hover:bg-amber-100 transition">
                                    <span class="font-bold">{{ $p->code }}</span> &middot; {{ $p->name }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <label class="block text-sm font-medium text-stone-700 mb-2">Metode Pembayaran: Transfer Bank Manual</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($bankAccounts as $bankKey => $bank)
                            <label class="flex items-start gap-2.5 p-3.5 rounded-xl border border-stone-200 hover:border-emerald-500 cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                                <input type="radio" name="bank_name" value="{{ $bankKey }}" {{ old('bank_name', 'BCA') === $bankKey ? 'checked' : '' }} class="mt-1 text-emerald-700 focus:ring-emerald-600">
                                <div class="text-xs">
                                    <span class="font-bold text-sm text-stone-900 block">{{ $bank['full_name'] }}</span>
                                    <span class="text-stone-600 block">No. Rek: {{ $bank['account_number'] }}</span>
                                    <span class="text-stone-400">a.n. {{ $bank['account_holder'] }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Catatan untuk Toko (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Tolong bungkus dengan bubble wrap ekstra"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>
            </section>
        </div>

        {{-- Right Column: Summary --}}
        <aside class="lg:col-span-5 bg-white rounded-2xl border border-stone-200 p-6 shadow-xs space-y-5 lg:sticky lg:top-22">
            <h2 class="text-lg font-bold text-stone-900">Ringkasan Pesanan</h2>

            <div class="divide-y divide-stone-100 max-h-72 overflow-y-auto pr-1">
                @foreach($items as $line)
                    <div class="py-3 flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-stone-900 truncate">{{ $line->book->title }}</p>
                            <p class="text-xs text-stone-500">{{ $line->quantity }} &times; Rp {{ number_format($line->unit_price, 0, ',', '.') }}</p>
                        </div>
                        <span class="font-bold text-stone-900 shrink-0">Rp {{ number_format($line->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-stone-200 space-y-2.5 text-sm">
                <div class="flex justify-between text-stone-600">
                    <span>Subtotal Buku</span>
                    <span class="font-semibold text-stone-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-stone-600">
                    <span>Biaya Kirim</span>
                    <span id="summaryShipping" class="font-semibold text-stone-900">Rp 0</span>
                </div>
                <div id="discountRow" class="hidden justify-between text-emerald-700 font-semibold">
                    <span>Diskon Promo (<span id="appliedPromoLabel"></span>)</span>
                    <span id="summaryDiscount">-Rp 0</span>
                </div>
                <div class="flex justify-between items-baseline pt-3 border-t border-stone-200">
                    <span class="text-base font-bold text-stone-900">Total Pembayaran</span>
                    <span id="summaryTotal" class="text-2xl font-extrabold text-emerald-800">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition shadow-sm">
                Buat Pesanan &amp; Lanjut ke Transfer Bank
            </button>
        </aside>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const subtotal = {{ (int) $subtotal }};
    const totalWeightGrams = {{ (int) $totalWeight }};
    const billableKg = Math.max(1, Math.ceil(Math.max(1, totalWeightGrams) / 1000));
    let currentDiscount = 0;

    const zoneSelect = document.getElementById('shipping_zone');
    const courierRadios = document.querySelectorAll('.courier-radio');
    const promoInput = document.getElementById('promo_code');
    const promoFeedback = document.getElementById('promoFeedback');
    const discountRow = document.getElementById('discountRow');
    const appliedPromoLabel = document.getElementById('appliedPromoLabel');
    const summaryShipping = document.getElementById('summaryShipping');
    const summaryDiscount = document.getElementById('summaryDiscount');
    const summaryTotal = document.getElementById('summaryTotal');

    function formatRp(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, num));
    }

    function calcShipping(baseRate, multiplier) {
        const raw = baseRate * multiplier * billableKg;
        return Math.round(raw / 500) * 500;
    }

    function updateTotals() {
        const selectedOption = zoneSelect.options[zoneSelect.selectedIndex];
        const baseRate = parseFloat(selectedOption.dataset.rate || '10000');

        let activeShipping = 0;
        courierRadios.forEach((radio) => {
            const mult = parseFloat(radio.dataset.multiplier || '1');
            const cost = calcShipping(baseRate, mult);
            const priceLabel = document.querySelector('.courier-price[data-courier="' + radio.value + '"]');
            if (priceLabel) {
                priceLabel.textContent = formatRp(cost);
            }
            if (radio.checked) {
                activeShipping = cost;
            }
        });

        summaryShipping.textContent = formatRp(activeShipping);
        const grandTotal = Math.max(0, subtotal - currentDiscount) + activeShipping;
        summaryTotal.textContent = formatRp(grandTotal);
    }

    async function validatePromoCode() {
        const code = promoInput.value.trim();
        if (!code) {
            currentDiscount = 0;
            discountRow.classList.add('hidden');
            discountRow.classList.remove('flex');
            promoFeedback.classList.add('hidden');
            updateTotals();
            return;
        }

        try {
            const res = await fetch('{{ route('checkout.validate-promo') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code }),
            });
            const data = await res.json();

            promoFeedback.classList.remove('hidden', 'text-emerald-700', 'text-rose-600');
            if (data.valid) {
                currentDiscount = parseInt(data.discount || 0, 10);
                promoFeedback.classList.add('text-emerald-700');
                promoFeedback.textContent = data.message + ' (Hemat ' + formatRp(currentDiscount) + ')';
                appliedPromoLabel.textContent = data.promo_code;
                summaryDiscount.textContent = '-' + formatRp(currentDiscount);
                discountRow.classList.remove('hidden');
                discountRow.classList.add('flex');
            } else {
                currentDiscount = 0;
                promoFeedback.classList.add('text-rose-600');
                promoFeedback.textContent = data.message;
                discountRow.classList.add('hidden');
                discountRow.classList.remove('flex');
            }
            updateTotals();
        } catch (err) {
            promoFeedback.classList.remove('hidden');
            promoFeedback.classList.add('text-rose-600');
            promoFeedback.textContent = 'Gagal memvalidasi kode promo.';
        }
    }

    window.selectPromo = function (code) {
        promoInput.value = code;
        validatePromoCode();
    };

    zoneSelect.addEventListener('change', updateTotals);
    courierRadios.forEach((r) => r.addEventListener('change', updateTotals));
    document.getElementById('applyPromoBtn').addEventListener('click', validatePromoCode);

    updateTotals();
    if (promoInput.value.trim() !== '') {
        validatePromoCode();
    }
})();
</script>
@endpush
