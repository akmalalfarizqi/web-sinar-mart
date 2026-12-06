@extends('layouts.app')

@section('title', 'Dashboard Pemilik | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Dashboard Pemilik</h1>
    <p class="text-xs text-neutral-500 mt-1">Ringkasan penjualan, grafik performa, laba kotor, stok menipis, dan antrean verifikasi.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="border border-neutral-200 rounded-lg p-4 bg-white hover:border-black transition-colors flex flex-col justify-between">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-medium text-neutral-500">Penjualan Hari Ini</p>
                <p class="text-xl font-semibold text-black mt-1">Rp{{ number_format($penjualanHariIni, 0, ',', '.') }}</p>
            </div>
            <div class="p-2 rounded-md bg-neutral-100 text-black shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-neutral-100 flex items-center justify-between text-[11px] text-neutral-500">
            <span>Omzet lunas hari ini</span>
            <a href="{{ route('pemilik.laporan') }}" class="text-black font-medium hover:underline">Laporan &rarr;</a>
        </div>
    </div>

    <div class="border border-neutral-200 rounded-lg p-4 bg-white hover:border-black transition-colors flex flex-col justify-between">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-medium text-neutral-500">Jumlah Transaksi</p>
                <p class="text-xl font-semibold text-black mt-1">{{ $jumlahTransaksi }} <span class="text-xs font-normal text-neutral-500">Struk</span></p>
            </div>
            <div class="p-2 rounded-md bg-neutral-100 text-black shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-neutral-100 flex items-center justify-between text-[11px] text-neutral-500">
            <span>Transaksi berstatus lunas</span>
            <a href="{{ route('pemilik.transaksi.index') }}" class="text-black font-medium hover:underline">Riwayat &rarr;</a>
        </div>
    </div>

    <div class="border border-neutral-200 rounded-lg p-4 bg-white hover:border-black transition-colors flex flex-col justify-between">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-medium text-neutral-500">Laba Kotor Hari Ini</p>
                <p class="text-xl font-semibold text-black mt-1">Rp{{ number_format($labaKotor, 0, ',', '.') }}</p>
            </div>
            <div class="p-2 rounded-md bg-emerald-600 text-white shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-neutral-100 flex items-center justify-between text-[11px] text-neutral-500">
            <span>Selisih harga jual &amp; beli</span>
            <a href="{{ route('pemilik.laporan') }}" class="text-black font-medium hover:underline">Detail &rarr;</a>
        </div>
    </div>

    <div class="border border-neutral-200 rounded-lg p-4 bg-white hover:border-black transition-colors flex flex-col justify-between">
        <div class="flex items-start justify-between gap-2">
            <div>
                <p class="text-xs font-medium text-neutral-500">Menunggu Verifikasi</p>
                <p class="text-xl font-semibold text-black mt-1">{{ $menungguVerifikasi }} <span class="text-xs font-normal text-neutral-500">Faktur</span></p>
            </div>
            <div class="p-2 rounded-md {{ $menungguVerifikasi > 0 ? 'bg-amber-400 text-black' : 'bg-neutral-100 text-black' }} shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
        </div>
        <div class="mt-3 pt-2.5 border-t border-neutral-100 flex items-center justify-between text-[11px] text-neutral-500">
            <span>{{ $menungguVerifikasi > 0 ? 'Perlu persetujuan pemilik' : 'Semua faktur terverifikasi' }}</span>
            <a href="{{ route('pemilik.verifikasi.index') }}" class="text-black font-medium hover:underline">Periksa &rarr;</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="border border-neutral-200 rounded-lg p-5 bg-white">
        <h2 class="text-sm font-semibold text-black mb-3">Tren Penjualan (7 Hari Terakhir)</h2>
        <div class="h-56">
            <canvas id="chartPenjualan"></canvas>
        </div>
    </div>
    <div class="border border-neutral-200 rounded-lg p-5 bg-white">
        <h2 class="text-sm font-semibold text-black mb-3">Grafik Barang Terlaris (Qty)</h2>
        <div class="h-56">
            <canvas id="chartTerlaris"></canvas>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="border border-neutral-200 rounded-lg overflow-x-auto">
        <div class="px-4 py-3 border-b border-neutral-200 bg-neutral-50">
            <h2 class="text-sm font-semibold text-black">Barang Terlaris</h2>
        </div>
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="border-b border-neutral-200 text-xs uppercase text-neutral-600">
                    <th class="px-4 py-2.5 font-medium">Kode</th>
                    <th class="px-4 py-2.5 font-medium">Nama Barang</th>
                    <th class="px-4 py-2.5 font-medium text-right">Terjual</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200">
                @forelse($barangTerlaris as $bt)
                    <tr>
                        <td class="px-4 py-2.5 font-mono text-xs">{{ $bt->kode }}</td>
                        <td class="px-4 py-2.5 font-medium">{{ $bt->nama }}</td>
                        <td class="px-4 py-2.5 text-right font-semibold">{{ $bt->total_qty }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-xs text-neutral-500">Belum ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border border-neutral-200 rounded-lg overflow-x-auto">
        <div class="px-4 py-3 border-b border-neutral-200 bg-neutral-50 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-black">Peringatan Stok Menipis</h2>
            <a href="{{ route('gudang.stok.menipis') }}" class="bg-amber-400 hover:bg-amber-500 text-black rounded-md px-3 py-1 text-xs font-medium transition-colors">Lihat Semua</a>
        </div>
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="border-b border-neutral-200 text-xs uppercase text-neutral-600">
                    <th class="px-4 py-2.5 font-medium">Kode</th>
                    <th class="px-4 py-2.5 font-medium">Nama Barang</th>
                    <th class="px-4 py-2.5 font-medium text-right">Sisa / Min</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200">
                @forelse($stokMenipis as $sm)
                    <tr>
                        <td class="px-4 py-2.5 font-mono text-xs">{{ $sm->kode }}</td>
                        <td class="px-4 py-2.5 font-medium">{{ $sm->nama }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-xs font-medium">
                                {{ $sm->stok }} / {{ $sm->stok_minimum }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-xs text-neutral-500">Semua stok aman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labelsPenjualan = @json($penjualan7Hari->pluck('tanggal'));
    const dataPenjualan = @json($penjualan7Hari->pluck('total'));

    new Chart(document.getElementById('chartPenjualan'), {
        type: 'line',
        data: {
            labels: labelsPenjualan,
            datasets: [{
                label: 'Omzet (Rp)',
                data: dataPenjualan,
                borderColor: '#000000',
                backgroundColor: 'rgba(0, 0, 0, 0.08)',
                borderWidth: 2,
                tension: 0.25,
                fill: true,
                pointBackgroundColor: '#000000'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f5f5f5' } },
                x: { grid: { display: false } }
            }
        }
    });

    const labelsTerlaris = @json($barangTerlaris->pluck('nama'));
    const dataTerlaris = @json($barangTerlaris->pluck('total_qty'));

    new Chart(document.getElementById('chartTerlaris'), {
        type: 'bar',
        data: {
            labels: labelsTerlaris,
            datasets: [{
                label: 'Terjual',
                data: dataTerlaris,
                backgroundColor: '#171717',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f5f5f5' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endsection