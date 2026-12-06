@extends('layouts.app')

@section('title', 'Pesanan Restok | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Pesanan Restok (PO)</h1>
    <p class="text-xs text-neutral-500 mt-1">Buat pesanan pembelian barang ke pemasok dan pantau statusnya.</p>
</div>

@if($errors->any())
    <div class="mb-5 border border-black rounded-md bg-neutral-100 px-4 py-3 text-xs text-black">
        <ul class="list-disc list-inside space-y-0.5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('gudang.pesanan.store') }}" class="border border-neutral-200 rounded-lg p-5 mb-6 space-y-4">
    @csrf
    <h2 class="text-sm font-semibold text-black">Buat Pesanan Baru</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Pemasok</label>
            <select name="pemasok_id" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="">-- Pilih Pemasok --</option>
                @foreach($pemasok as $p)
                    <option value="{{ $p->id }}" {{ old('pemasok_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Barang</label>
            <select name="kode_barang" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                    <option value="{{ $b->kode }}" {{ old('kode_barang') == $b->kode ? 'selected' : '' }}>
                        {{ $b->kode }} - {{ $b->nama }} (Stok: {{ $b->stok }}/{{ $b->stok_minimum }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Jumlah Pesanan</label>
            <input type="number" name="jumlah_pesanan" min="1" value="{{ old('jumlah_pesanan', 24) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>

        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
        <div class="flex-1 w-full">
            <label class="block text-xs font-medium text-neutral-700 mb-1">Catatan (Opsional)</label>
            <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Pengisian stok menipis" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <button type="submit" class="bg-black text-white rounded-md px-5 py-2.5 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer shrink-0">
            Terbitkan Pesanan
        </button>
    </div>
</form>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. PO</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Pemasok</th>
                <th class="px-4 py-3 font-medium">Barang</th>
                <th class="px-4 py-3 font-medium text-center">Jumlah</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($pesanan as $po)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $po->no_po }}</td>
                    <td class="px-4 py-3 text-xs">{{ $po->tanggal }}</td>
                    <td class="px-4 py-3 font-medium">{{ $po->pemasok->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $po->barang->nama ?? $po->kode_barang }}</td>
                    <td class="px-4 py-3 text-center">{{ $po->jumlah_pesanan }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($po->status === 'diterima')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Diterima</span>
                        @elseif($po->status === 'dibatalkan')
                            <span class="inline-block bg-red-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Dibatalkan</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Menunggu Penerimaan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada pesanan restok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection