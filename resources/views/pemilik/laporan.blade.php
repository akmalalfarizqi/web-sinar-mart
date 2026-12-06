@extends('layouts.app')

@section('title', 'Laporan & Laba Kotor | Sinar Mart')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-black">Laporan Penjualan &amp; Laba Kotor</h1>
        <p class="text-xs text-neutral-500 mt-1">Rekap omzet, metode pembayaran, dan margin keuntungan per barang.</p>
    </div>

    <form method="GET" action="{{ route('pemilik.laporan') }}" class="flex items-center gap-2">
        <select name="periode" onchange="this.form.submit()" class="border border-neutral-300 rounded-md px-3 py-2 text-xs text-black bg-white focus:outline-none focus:border-black">
            <option value="semua" {{ $periode === 'semua' ? 'selected' : '' }}>Semua Periode</option>
            <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Hari Ini</option>
            <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>Minggu Ini</option>
            <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulan Ini</option>
        </select>
        <button type="button" onclick="window.print()" class="border border-neutral-300 rounded-md px-4 py-2 text-xs font-medium text-black hover:bg-neutral-100 transition-colors cursor-pointer">
            Cetak
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="border border-neutral-200 rounded-lg p-5 bg-white">
        <p class="text-xs text-neutral-500">Total Omzet ({{ ucfirst($periode) }})</p>
        <p class="text-2xl font-semibold text-black mt-1">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</p>
    </div>
    <div class="border border-neutral-200 rounded-lg p-5 bg-white">
        <p class="text-xs text-neutral-500 mb-2">Komposisi Metode Pembayaran</p>
        <div class="space-y-1 text-sm">
            @forelse($metodeBayar as $mb)
                <div class="flex justify-between">
                    <span class="uppercase text-xs font-medium">{{ $mb->metode_bayar }} ({{ $mb->jumlah }}x)</span>
                    <span class="font-medium">Rp{{ number_format($mb->nominal, 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="text-xs text-neutral-400">Tidak ada transaksi pada periode ini.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <div class="px-4 py-3 border-b border-neutral-200 bg-neutral-50">
        <h2 class="text-sm font-semibold text-black">Laba Kotor per Barang</h2>
    </div>
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">Kode</th>
                <th class="px-4 py-3 font-medium">Nama Barang</th>
                <th class="px-4 py-3 font-medium text-center">Qty Terjual</th>
                <th class="px-4 py-3 font-medium text-right">Omzet</th>
                <th class="px-4 py-3 font-medium text-right">Laba Kotor</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($labaPerBarang as $lb)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $lb->kode }}</td>
                    <td class="px-4 py-3 font-medium">{{ $lb->nama }}</td>
                    <td class="px-4 py-3 text-center">{{ $lb->qty }}</td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($lb->omzet, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-black">Rp{{ number_format($lb->laba_kotor, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection