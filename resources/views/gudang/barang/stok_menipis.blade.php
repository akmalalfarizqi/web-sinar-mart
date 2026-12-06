@extends('layouts.app')

@section('title', 'Stok Menipis | Sinar Mart')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-black">Peringatan Stok Menipis</h1>
        <p class="text-xs text-neutral-500 mt-1">Barang aktif dengan jumlah stok di bawah atau sama dengan batas minimum.</p>
    </div>
    <a href="{{ url('/gudang/pesanan') }}" class="bg-black text-white rounded-md px-4 py-2 text-xs font-medium hover:bg-neutral-800 transition-colors">
        Buat Pesanan Restok
    </a>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">Kode</th>
                <th class="px-4 py-3 font-medium">Nama Barang</th>
                <th class="px-4 py-3 font-medium text-center">Stok Saat Ini</th>
                <th class="px-4 py-3 font-medium text-center">Stok Minimum</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($barang as $item)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $item->kode }}</td>
                    <td class="px-4 py-3 font-medium">{{ $item->nama }}</td>
                    <td class="px-4 py-3 text-center font-semibold text-black">{{ $item->stok }} {{ $item->satuan }}</td>
                    <td class="px-4 py-3 text-center text-neutral-600">{{ $item->stok_minimum }} {{ $item->satuan }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block bg-amber-400 text-black rounded px-2.5 py-0.5 text-[11px]">
                            Perlu Restok
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-xs text-neutral-500">Semua stok barang masih aman di atas batas minimum.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection