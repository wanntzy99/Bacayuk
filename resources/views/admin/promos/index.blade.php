@extends('layouts.admin')

@section('title', 'Kelola Promo — BacaYuk')
@section('header', 'Manajemen Kode Promo')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.promos.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
        + Buat Promo Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-5 py-3">Kode &amp; Nama</th>
                    <th class="px-5 py-3">Diskon</th>
                    <th class="px-5 py-3">Min. Belanja</th>
                    <th class="px-5 py-3">Pemakaian</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($promos as $promo)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-5 py-3">
                            <code class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-bold text-xs">{{ $promo->code }}</code>
                            <p class="font-semibold text-stone-900 mt-0.5">{{ $promo->name }}</p>
                        </td>
                        <td class="px-5 py-3 font-bold text-emerald-700">
                            @if($promo->discount_type === 'percentage')
                                {{ $promo->discount_value }}%
                                @if($promo->max_discount)
                                    <span class="text-xs text-stone-400 font-normal block">Maks Rp {{ number_format($promo->max_discount, 0, ',', '.') }}</span>
                                @endif
                            @else
                                Rp {{ number_format($promo->discount_value, 0, ',', '.') }}
                            @endif
                        </td>
                        <td class="px-5 py-3 text-stone-700">Rp {{ number_format($promo->min_purchase, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-xs text-stone-600">
                            {{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}
                        </td>
                        <td class="px-5 py-3">
                            @if($promo->is_active)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-stone-200 text-stone-600 text-xs font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('admin.promos.edit', $promo) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                            <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" class="inline" onsubmit="return confirm('Hapus promo ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-stone-400">Belum ada kode promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-stone-100">{{ $promos->links() }}</div>
</div>
@endsection
