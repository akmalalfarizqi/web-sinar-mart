@extends('layouts.app')

@section('title', 'Jejak Perubahan | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Jejak Perubahan (Audit Log)</h1>
    <p class="text-xs text-neutral-500 mt-1">Catatan seluruh perubahan sensitif: harga, verifikasi penerimaan, retur, duplikat, dan pelunasan utang.</p>
</div>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">Waktu</th>
                <th class="px-4 py-3 font-medium">Pengguna</th>
                <th class="px-4 py-3 font-medium">Tabel &amp; Aksi</th>
                <th class="px-4 py-3 font-medium">Perubahan</th>
                <th class="px-4 py-3 font-medium">Alasan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($jejak as $j)
                <tr>
                    <td class="px-4 py-3 text-xs whitespace-nowrap">{{ $j->waktu }}</td>
                    <td class="px-4 py-3 text-xs font-medium">{{ $j->pengguna->nama ?? 'Sistem' }}</td>
                    <td class="px-4 py-3 text-xs">
                        <span class="font-mono">{{ $j->tabel }}</span>
                        <div class="text-neutral-500">{{ $j->aksi }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs font-mono">
                        <div class="text-neutral-500">{{ $j->nilai_lama }}</div>
                        <div class="text-black">&rarr; {{ $j->nilai_baru }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $j->alasan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada catatan jejak perubahan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection