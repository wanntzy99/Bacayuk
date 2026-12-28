@extends('layouts.admin')

@section('title', 'Kelola Penerbit — BacaYuk')
@section('header', 'Manajemen Penerbit')

@section('content')
<div class="flex justify-end">
    <a href="{{ route('admin.publishers.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold transition">
        + Tambah Penerbit
    </a>
</div>

<div class="bg-white rounded-2xl border border-stone-200 shadow-xs overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-stone-50 text-xs uppercase text-stone-500">
            <tr>
                <th class="px-5 py-3">Nama Penerbit</th>
                <th class="px-5 py-3">Kota</th>
                <th class="px-5 py-3">Deskripsi</th>
                <th class="px-5 py-3">Jumlah Buku</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @forelse($publishers as $publisher)
                <tr class="hover:bg-stone-50/70">
                    <td class="px-5 py-3 font-bold text-stone-900">{{ $publisher->name }}</td>
                    <td class="px-5 py-3 text-stone-600">{{ $publisher->city ?? '-' }}</td>
                    <td class="px-5 py-3 text-stone-600 max-w-md truncate">{{ $publisher->description ?? '-' }}</td>
                    <td class="px-5 py-3 font-semibold text-stone-800">{{ $publisher->books_count }}</td>
                    <td class="px-5 py-3 text-right space-x-2">
                        <a href="{{ route('admin.publishers.edit', $publisher) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                        <form action="{{ route('admin.publishers.destroy', $publisher) }}" method="POST" class="inline" onsubmit="return confirm('Hapus penerbit ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-stone-400">Belum ada penerbit.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-stone-100">{{ $publishers->links() }}</div>
</div>
@endsection
