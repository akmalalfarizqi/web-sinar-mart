@extends('layouts.app')

@section('title', 'Buka / Tutup Shift | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Buka &amp; Tutup Shift Kasir</h1>
    <p class="text-xs text-neutral-500 mt-1">Satu kasir hanya boleh memiliki satu shift terbuka pada satu waktu.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <form method="POST" action="{{ route('kasir.shift.buka') }}" class="border border-neutral-200 rounded-lg p-5 space-y-4">
        @csrf
        <h2 class="text-sm font-semibold text-black">Buka Shift Baru</h2>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Modal Awal Laci (Rp)</label>
            <input type="number" name="modal_awal" min="0" value="200000" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <button type="submit" class="bg-black text-white rounded-md px-5 py-2 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
            Buka Shift
        </button>
    </form>

    <div class="border border-neutral-200 rounded-lg p-5 space-y-4">
        <h2 class="text-sm font-semibold text-black">Tutup Shift Aktif</h2>
        @if($shiftAktif)
            <div class="text-xs space-y-1 bg-neutral-50 border border-neutral-200 rounded-md p-3">
                <div class="flex justify-between"><span>Modal Awal</span><span>Rp{{ number_format($shiftAktif->modal_awal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Penjualan Tunai</span><span>Rp{{ number_format($ringkasanAktif['tunai'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Penjualan QRIS</span><span>Rp{{ number_format($ringkasanAktif['qris'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Penjualan Transfer</span><span>Rp{{ number_format($ringkasanAktif['transfer'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between font-semibold border-t border-neutral-200 pt-1 mt-1">
                    <span>Uang Seharusnya (Modal + Tunai)</span>
                    <span>Rp{{ number_format($ringkasanAktif['seharusnya'], 0, ',', '.') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('kasir.shift.tutup') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Uang Fisik di Laci (Rp)</label>
                    <input type="number" name="uang_fisik" min="0" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
                </div>
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Catatan Klarifikasi (Bila ada selisih)</label>
                    <input type="text" name="catatan_klarifikasi" placeholder="Contoh: Catatan laci ambil Rp5.000" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
                </div>
                <button type="submit" class="bg-black text-white rounded-md px-5 py-2 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
                    Tutup &amp; Kunci Shift
                </button>
            </form>
        @else
            <p class="text-xs text-neutral-500">Saat ini tidak ada shift yang terbuka.</p>
        @endif
    </div>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">Waktu Buka</th>
                <th class="px-4 py-3 font-medium">Waktu Tutup</th>
                <th class="px-4 py-3 font-medium text-right">Modal</th>
                <th class="px-4 py-3 font-medium text-right">Uang Fisik</th>
                <th class="px-4 py-3 font-medium text-right">Selisih</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($riwayatShift as $rs)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $rs->waktu_buka }}</td>
                    <td class="px-4 py-3 text-xs">{{ $rs->waktu_tutup ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($rs->modal_awal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">{{ $rs->uang_fisik !== null ? 'Rp' . number_format($rs->uang_fisik, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3 text-right font-medium">{{ $rs->selisih !== null ? 'Rp' . number_format($rs->selisih, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($rs->terkunci)
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Terkunci</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Terbuka</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada riwayat shift.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection