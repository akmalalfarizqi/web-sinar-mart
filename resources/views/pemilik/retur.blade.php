@extends('layouts.app')

@section('title', 'Persetujuan Retur | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Persetujuan Retur Pelanggan</h1>
    <p class="text-xs text-neutral-500 mt-1">Barang layak jual menambah stok; barang rusak tidak menambah stok dan dicatat sebagai kerugian.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Retur &amp; Transaksi</th>
                <th class="px-4 py-3 font-medium">Barang</th>
                <th class="px-4 py-3 font-medium">Alasan &amp; Tindakan</th>
                <th class="px-4 py-3 font-medium text-center">Kondisi</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($retur as $r)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">
                        <div>{{ $r->no_retur }}</div>
                        <div class="text-neutral-500">{{ $r->transaksi->no_transaksi ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs font-medium">
                        {{ $r->barang->nama ?? $r->kode_barang }} ({{ $r->jumlah }})
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <div>{{ $r->alasan }}</div>
                        <div class="text-neutral-500">Tindakan: {{ str_replace('_', ' ', $r->tindakan) }}</div>
                    </td>
                    <td class="px-4 py-3 text-center text-xs">
                        {{ $r->layak_jual ? 'Layak Jual' : 'Rusak (Kerugian)' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($r->status === 'disetujui')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Disetujui</span>
                        @elseif($r->status === 'ditolak')
                            <span class="inline-block bg-red-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Ditolak</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Menunggu</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($r->status === 'menunggu')
                            <div class="inline-flex items-center gap-2">
                                <form method="POST" action="{{ route('pemilik.retur.proses', $r->id) }}" class="m-0">
                                    @csrf
                                    <input type="hidden" name="aksi" value="setuju">
                                    <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-emerald-600 hover:border-emerald-600 hover:text-white transition-colors cursor-pointer">
                                        Setujui
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('pemilik.retur.proses', $r->id) }}" class="m-0">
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
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada pengajuan retur.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection