@extends('layouts.app')

@section('title', 'Verifikasi Penerimaan | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Verifikasi Penerimaan Barang</h1>
    <p class="text-xs text-neutral-500 mt-1">Persetujuan menambah stok jual hanya sebesar jumlah baik; jumlah rusak masuk daftar retur pemasok dan kebutuhan pengadaan diperbarui otomatis.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto mb-8">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Faktur</th>
                <th class="px-4 py-3 font-medium">Pemasok</th>
                <th class="px-4 py-3 font-medium">Rincian Kondisi</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($penerimaan as $pn)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">
                        <div>{{ $pn->no_faktur }}</div>
                        <div class="text-neutral-500">{{ $pn->tanggal }}</div>
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $pn->pemasok->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs">
                        @foreach($pn->details as $d)
                            <div>{{ $d->barang->nama ?? $d->kode_barang }}</div>
                            <div class="text-neutral-600">Faktur: {{ $d->jumlah_faktur }} | Baik: {{ $d->jumlah_baik }} | Rusak: {{ $d->jumlah_rusak }}</div>
                            @if($d->catatan)
                                <div class="text-neutral-500">Catatan: {{ $d->catatan }}</div>
                            @endif
                        @endforeach
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($pn->status_verifikasi === 'disetujui')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Disetujui</span>
                        @elseif($pn->status_verifikasi === 'ditolak')
                            <span class="inline-block bg-red-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Ditolak</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Menunggu</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($pn->status_verifikasi === 'menunggu')
                            <div class="inline-flex items-center gap-2">
                                <form method="POST" action="{{ route('pemilik.verifikasi.proses', $pn->id) }}" class="m-0">
                                    @csrf
                                    <input type="hidden" name="aksi" value="setuju">
                                    <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-emerald-600 hover:border-emerald-600 hover:text-white transition-colors cursor-pointer">
                                        Setujui
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('pemilik.verifikasi.proses', $pn->id) }}" class="m-0">
                                    @csrf
                                    <input type="hidden" name="aksi" value="tolak">
                                    <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-red-600 hover:border-red-600 hover:text-white transition-colors cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-neutral-400">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data penerimaan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div>
        <h2 class="text-sm font-semibold text-black mb-3">Daftar Retur Pemasok (Barang Masuk Rusak)</h2>
        <div class="border border-neutral-200 rounded-lg overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                        <th class="px-4 py-2.5 font-medium">No. Faktur</th>
                        <th class="px-4 py-2.5 font-medium">Pemasok &amp; Barang</th>
                        <th class="px-4 py-2.5 font-medium text-center">Rusak</th>
                        <th class="px-4 py-2.5 font-medium text-center">Status Klaim</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 text-xs">
                    @forelse($returPemasok as $rp)
                        <tr>
                            <td class="px-4 py-3 font-mono">
                                <div>{{ $rp->penerimaan->no_faktur ?? '-' }}</div>
                                <div class="text-neutral-500">{{ $rp->penerimaan->tanggal ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-black">{{ $rp->penerimaan->pemasok->nama ?? '-' }}</div>
                                <div class="text-neutral-600">{{ $rp->barang->nama ?? $rp->kode_barang }}</div>
                                @if($rp->catatan)
                                    <div class="text-neutral-500">{{ $rp->catatan }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block bg-red-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">{{ $rp->jumlah_rusak }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(($rp->penerimaan->status_verifikasi ?? '') === 'disetujui')
                                    <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Klaim Retur</span>
                                @elseif(($rp->penerimaan->status_verifikasi ?? '') === 'ditolak')
                                    <span class="inline-block bg-neutral-200 text-black rounded px-2 py-0.5 text-[11px] font-medium">Ditolak</span>
                                @else
                                    <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-neutral-500">Tidak ada barang masuk rusak.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <h2 class="text-sm font-semibold text-black mb-3">Daftar Kebutuhan Pengadaan (Stok Menipis)</h2>
        <div class="border border-neutral-200 rounded-lg overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                        <th class="px-4 py-2.5 font-medium">Barang</th>
                        <th class="px-4 py-2.5 font-medium text-right">Stok</th>
                        <th class="px-4 py-2.5 font-medium text-right">Minimum</th>
                        <th class="px-4 py-2.5 font-medium text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 text-xs">
                    @forelse($stokMenipis as $sm)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-black">{{ $sm->nama }}</div>
                                <div class="font-mono text-neutral-500">{{ $sm->kode }}</div>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-red-600">{{ $sm->stok }} {{ $sm->satuan }}</td>
                            <td class="px-4 py-3 text-right text-neutral-600">{{ $sm->stok_minimum }} {{ $sm->satuan }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Perlu Restok</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-neutral-500">Semua stok barang aman di atas batas minimum.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection