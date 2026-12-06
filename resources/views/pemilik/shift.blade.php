@extends('layouts.app')

@section('title', 'Ringkasan Shift | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Ringkasan Tutup Shift</h1>
    <p class="text-xs text-neutral-500 mt-1">Rekonsiliasi modal awal, penjualan per metode bayar, uang fisik, selisih, dan catatan klarifikasi.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">Kasir &amp; Waktu</th>
                <th class="px-4 py-3 font-medium text-right">Modal Awal</th>
                <th class="px-4 py-3 font-medium text-right">Penjualan</th>
                <th class="px-4 py-3 font-medium text-right">Seharusnya</th>
                <th class="px-4 py-3 font-medium text-right">Uang Fisik</th>
                <th class="px-4 py-3 font-medium text-right">Selisih</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
                <th class="px-4 py-3 font-medium">Catatan Klarifikasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($shifts as $s)
                <tr>
                    <td class="px-4 py-3 text-xs">
                        <div class="font-medium text-black">{{ $s->kasir->nama ?? '-' }}</div>
                        <div class="text-neutral-500">Buka: {{ $s->waktu_buka }}</div>
                        <div class="text-neutral-500">Tutup: {{ $s->waktu_tutup ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($s->modal_awal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right text-xs">
                        <div>Tunai: Rp{{ number_format($s->total_tunai, 0, ',', '.') }}</div>
                        <div class="text-neutral-500">QRIS: Rp{{ number_format($s->total_qris, 0, ',', '.') }}</div>
                        <div class="text-neutral-500">Transfer: Rp{{ number_format($s->total_transfer, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($s->uang_seharusnya, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">
                        {{ $s->uang_fisik !== null ? 'Rp' . number_format($s->uang_fisik, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-right font-medium">
                        {{ $s->selisih !== null ? 'Rp' . number_format($s->selisih, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($s->terkunci)
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Terkunci</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Terbuka</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-neutral-700 max-w-xs">
                        @if($s->catatan_klarifikasi)
                            <div class="border border-amber-400 rounded-md bg-amber-50 px-2.5 py-1.5 text-black">
                                {{ $s->catatan_klarifikasi }}
                            </div>
                        @else
                            <span class="text-neutral-400">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data shift.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection