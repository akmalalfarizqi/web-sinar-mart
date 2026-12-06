@extends('layouts.app')

@section('title', 'Data Barang | Sinar Mart')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-black">Data Barang</h1>
        <p class="text-xs text-neutral-500 mt-1">Kelola daftar barang, harga, dan status ketersediaan.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('gudang.stok.menipis') }}" class="bg-amber-400 rounded-md px-4 py-2 text-xs font-medium text-black hover:bg-amber-500 transition-colors">
            Stok Menipis
        </a>
        <a href="{{ route('gudang.barang.create') }}" class="bg-black text-white rounded-md px-4 py-2 text-xs font-medium hover:bg-neutral-800 transition-colors">
            + Tambah Barang
        </a>
    </div>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">Kode</th>
                <th class="px-4 py-3 font-medium">Nama Barang</th>
                <th class="px-4 py-3 font-medium">Kategori</th>
                <th class="px-4 py-3 font-medium text-right">Harga Beli</th>
                <th class="px-4 py-3 font-medium text-right">Harga Jual</th>
                <th class="px-4 py-3 font-medium text-center">Stok</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($barang as $item)
                <tr class="{{ $item->aktif ? 'bg-white' : 'bg-neutral-50 text-neutral-400' }}">
                    <td class="px-4 py-3 font-mono text-xs">{{ $item->kode }}</td>
                    <td class="px-4 py-3 font-medium">{{ $item->nama }}</td>
                    <td class="px-4 py-3 text-xs">{{ $item->kategori }} ({{ $item->satuan }})</td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        <span>{{ $item->stok }}</span>
                        @if($item->aktif && $item->stok <= $item->stok_minimum)
                            <span class="ml-1 inline-block rounded px-1.5 py-0.5 text-[10px] font-medium bg-amber-400 text-black">
                                Menipis (Min {{ $item->stok_minimum }})
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($item->aktif)
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Aktif</span>
                        @else
                            <span class="inline-block bg-neutral-200 text-neutral-600 rounded px-2 py-0.5 text-[11px] font-medium">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('gudang.barang.edit', $item->kode) }}" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-colors">
                                Ubah
                            </a>
                            <form method="POST" action="{{ route('gudang.barang.nonaktifkan', $item->kode) }}" onsubmit="return confirm('Ubah status aktif barang ini?')" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black {{ $item->aktif ? 'hover:bg-red-600 hover:border-red-600' : 'hover:bg-emerald-600 hover:border-emerald-600' }} hover:text-white transition-colors cursor-pointer">
                                    {{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection