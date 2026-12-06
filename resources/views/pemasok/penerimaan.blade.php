@extends('layouts.app')

@section('title', 'Status Penerimaan | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Status Penerimaan Barang</h1>
    <p class="text-xs text-neutral-500 mt-1">Rincian jumlah faktur, kondisi baik/rusak, dan status verifikasi dari Toko Sinar Mart.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Faktur</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Rincian Barang</th>
                <th class="px-4 py-3 font-medium text-center">Status Verifikasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($penerimaan as $pn)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $pn->no_faktur }}</td>
                    <td class="px-4 py-3 text-xs">{{ $pn->tanggal }}</td>
                    <td class="px-4 py-3 text-xs">
                        @foreach($pn->details as $d)
                            <div class="font-medium text-black">{{ $d->barang->nama ?? $d->kode_barang }}</div>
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
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada riwayat penerimaan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection