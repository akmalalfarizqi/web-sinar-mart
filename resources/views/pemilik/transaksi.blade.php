@extends('layouts.app')

@section('title', 'Status Transaksi | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Status Transaksi</h1>
    <p class="text-xs text-neutral-500 mt-1">Transaksi lunas bersifat tetap (tidak dapat diubah atau dihapus). Penandaan diduga duplikat wajib disertai alasan.</p>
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

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Transaksi</th>
                <th class="px-4 py-3 font-medium">Waktu &amp; Kasir</th>
                <th class="px-4 py-3 font-medium">Rincian</th>
                <th class="px-4 py-3 font-medium text-right">Total</th>
                <th class="px-4 py-3 font-medium text-center">Status</th>
                <th class="px-4 py-3 font-medium">Penandaan Duplikat</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($transaksi as $t)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">
                        <div>{{ $t->no_transaksi }}</div>
                        <div class="text-neutral-500">{{ $t->kunci_idempoten ?? 'Tanpa kunci' }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        <div>{{ $t->waktu }}</div>
                        <div class="text-neutral-500">Kasir: {{ $t->shift->kasir->nama ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">
                        @foreach($t->details as $d)
                            <div>{{ $d->barang->nama ?? $d->kode_barang }} ({{ $d->jumlah }}x)</div>
                        @endforeach
                    </td>
                    <td class="px-4 py-3 text-right font-medium">Rp{{ number_format($t->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($t->status === 'lunas')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Lunas</span>
                        @else
                            <span class="inline-block bg-red-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Diduga Duplikat</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($t->status === 'lunas')
                            <form method="POST" action="{{ route('pemilik.transaksi.duplikat', $t->id) }}" class="flex items-center gap-2 m-0">
                                @csrf
                                <input type="text" name="alasan" required placeholder="Alasan penandaan..." class="border border-neutral-300 rounded-md px-2.5 py-1 text-xs w-40 focus:outline-none focus:border-black">
                                <button type="submit" class="inline-flex items-center justify-center w-28 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-red-600 hover:border-red-600 hover:text-white transition-colors cursor-pointer shrink-0">
                                    Tandai Duplikat
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-neutral-400">Sudah ditandai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection