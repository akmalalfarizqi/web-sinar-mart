@extends('layouts.app')

@section('title', 'Pesanan Restok Pemasok | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Pesanan Restok untuk {{ Auth::user()->nama }}</h1>
    <p class="text-xs text-neutral-500 mt-1">Daftar pesanan pembelian yang ditujukan khusus ke akun pemasok Anda.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. PO</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Barang</th>
                <th class="px-4 py-3 font-medium text-center">Jumlah</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
                <th class="px-4 py-3 font-medium">Konfirmasi Pengiriman</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($pesanan as $po)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $po->no_po }}</td>
                    <td class="px-4 py-3 text-xs">{{ $po->tanggal }}</td>
                    <td class="px-4 py-3 font-medium">
                        {{ $po->barang->nama ?? $po->kode_barang }}
                        @if($po->catatan)
                            <div class="text-xs font-normal text-neutral-500 mt-0.5">{{ $po->catatan }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">{{ $po->jumlah_pesanan }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($po->status === 'diterima')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Diterima</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Menunggu Penerimaan</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($po->status === 'menunggu_penerimaan')
                            <form method="POST" action="{{ route('pemasok.pesanan.konfirmasi', $po->id) }}" class="flex items-center gap-2 m-0">
                                @csrf
                                <input type="text" name="no_faktur_kirim" required placeholder="No. Faktur..." class="border border-neutral-300 rounded-md px-2.5 py-1 text-xs w-32 focus:outline-none focus:border-black">
                                <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-emerald-600 hover:border-emerald-600 hover:text-white transition-colors cursor-pointer shrink-0">
                                    Kirim
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-neutral-400">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada pesanan restok untuk pemasok ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection