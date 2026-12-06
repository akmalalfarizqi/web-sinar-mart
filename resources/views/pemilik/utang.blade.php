@extends('layouts.app')

@section('title', 'Utang Pemasok | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Data Pembayaran Pemasok</h1>
    <p class="text-xs text-neutral-500 mt-1">Pantau status pembayaran tunai maupun utang dagang beserta jatuh tempo.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Faktur</th>
                <th class="px-4 py-3 font-medium">Pemasok</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Jatuh Tempo</th>
                <th class="px-4 py-3 font-medium text-center">Status Bayar</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($penerimaan as $pn)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $pn->no_faktur }}</td>
                    <td class="px-4 py-3 font-medium">{{ $pn->pemasok->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs">{{ $pn->tanggal }}</td>
                    <td class="px-4 py-3 text-xs">{{ $pn->jatuh_tempo ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($pn->status_bayar === 'tunai')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Lunas (Tunai)</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Utang</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($pn->status_bayar === 'utang')
                            <form method="POST" action="{{ route('pemilik.utang.lunasi', $pn->id) }}" onsubmit="return confirm('Tandai faktur ini sebagai lunas?')" class="m-0">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-emerald-600 hover:border-emerald-600 hover:text-white transition-colors cursor-pointer">
                                    Lunasi Utang
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-neutral-400">Lunas</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data pembayaran pemasok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection