@extends('layouts.app')

@section('title', 'Status Pembayaran | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Status Pembayaran Pengadaan</h1>
    <p class="text-xs text-neutral-500 mt-1">Status pembayaran tunai (lunas) atau utang dagang beserta jatuh tempo.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Faktur</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Jatuh Tempo</th>
                <th class="px-4 py-3 font-medium text-center">Status Pembayaran</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($pembayaran as $pb)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $pb->no_faktur }}</td>
                    <td class="px-4 py-3 text-xs">{{ $pb->tanggal }}</td>
                    <td class="px-4 py-3 text-xs">{{ $pb->jatuh_tempo ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($pb->status_bayar === 'tunai')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Lunas (Tunai)</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Utang</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data pembayaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection