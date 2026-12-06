@extends('layouts.app')

@section('title', 'Pengajuan Retur | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Pengajuan Retur Pelanggan</h1>
    <p class="text-xs text-neutral-500 mt-1">Syarat retur: menyertakan nomor transaksi sah dan maksimal 2 hari setelah tanggal pembelian.</p>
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

<form method="POST" action="{{ route('kasir.retur.store') }}" class="border border-neutral-200 rounded-lg p-5 mb-6 space-y-4">
    @csrf
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Nomor Transaksi</label>
            <input type="text" name="no_transaksi" value="{{ old('no_transaksi') }}" required placeholder="Contoh: TRX-20261206-0001" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Kode Barang</label>
            <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" required placeholder="Contoh: B003" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Jumlah</label>
            <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Alasan Retur</label>
            <input type="text" name="alasan" value="{{ old('alasan') }}" required placeholder="Contoh: Botol bocor" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Tindakan</label>
            <select name="tindakan" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="uang_kembali">Uang Kembali</option>
                <option value="tukar_barang">Tukar Barang</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Kondisi Barang</label>
            <select name="layak_jual" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="0">Rusak / Tidak Layak Jual</option>
                <option value="1">Baik / Layak Jual</option>
            </select>
        </div>
    </div>

    <button type="submit" class="bg-black text-white rounded-md px-5 py-2 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
        Ajukan Retur
    </button>
</form>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Retur</th>
                <th class="px-4 py-3 font-medium">No. Transaksi</th>
                <th class="px-4 py-3 font-medium">Barang</th>
                <th class="px-4 py-3 font-medium">Alasan</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($retur as $r)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $r->no_retur }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $r->transaksi->no_transaksi ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs">{{ $r->barang->nama ?? $r->kode_barang }} ({{ $r->jumlah }})</td>
                    <td class="px-4 py-3 text-xs">{{ $r->alasan }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($r->status === 'disetujui')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Disetujui</span>
                        @elseif($r->status === 'ditolak')
                            <span class="inline-block bg-red-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Ditolak</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Menunggu</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada pengajuan retur.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection