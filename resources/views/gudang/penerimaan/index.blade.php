@extends('layouts.app')

@section('title', 'Penerimaan Barang | Sinar Mart')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-semibold text-black">Penerimaan Barang &amp; Pembayaran Pengadaan</h1>
    <p class="text-xs text-neutral-500 mt-1">Catat barang masuk sesuai kondisi fisik. Stok jual bertambah setelah diverifikasi Pemilik.</p>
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

<form method="POST" action="{{ route('gudang.penerimaan.store') }}" class="border border-neutral-200 rounded-lg p-5 mb-6 space-y-4">
    @csrf
    <h2 class="text-sm font-semibold text-black">Catat Penerimaan Baru</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Nomor Faktur</label>
            <input type="text" name="no_faktur" value="{{ old('no_faktur') }}" required placeholder="Contoh: FKT-20261206-001" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Pemasok</label>
            <select name="pemasok_id" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="">-- Pilih Pemasok --</option>
                @foreach($pemasok as $p)
                    <option value="{{ $p->id }}" {{ old('pemasok_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Terima</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Barang</label>
            <select name="kode_barang" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                    <option value="{{ $b->kode }}" {{ old('kode_barang') == $b->kode ? 'selected' : '' }}>{{ $b->kode }} - {{ $b->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Jumlah Faktur</label>
            <input type="number" name="jumlah_faktur" min="1" value="{{ old('jumlah_faktur', 24) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Jumlah Baik</label>
            <input type="number" name="jumlah_baik" min="0" value="{{ old('jumlah_baik', 22) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Jumlah Rusak</label>
            <input type="number" name="jumlah_rusak" min="0" value="{{ old('jumlah_rusak', 2) }}" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Metode Pembayaran</label>
            <select name="status_bayar" id="status_bayar" onchange="toggleJatuhTempo()" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="tunai" {{ old('status_bayar') === 'tunai' ? 'selected' : '' }}>Tunai (Lunas)</option>
                <option value="utang" {{ old('status_bayar') === 'utang' ? 'selected' : '' }}>Utang Dagang</option>
            </select>
        </div>
        <div id="wrap_jatuh_tempo">
            <label class="block text-xs font-medium text-neutral-700 mb-1">Tanggal Jatuh Tempo (Jika Utang)</label>
            <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo') }}" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <div>
            <label class="block text-xs font-medium text-neutral-700 mb-1">Catatan Kondisi</label>
            <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: 2 botol penyok" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
    </div>

    <button type="submit" class="bg-black text-white rounded-md px-5 py-2.5 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
        Simpan Penerimaan
    </button>
</form>

<div class="border border-neutral-200 rounded-lg overflow-x-auto">
    <table class="w-full text-left text-sm border-collapse">
        <thead>
            <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                <th class="px-4 py-3 font-medium">No. Faktur</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium">Pemasok</th>
                <th class="px-4 py-3 font-medium">Rincian Barang</th>
                <th class="px-4 py-3 font-medium text-center">Verifikasi</th>
                <th class="px-4 py-3 font-medium text-center">Pembayaran</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-200">
            @forelse($penerimaan as $pn)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $pn->no_faktur }}</td>
                    <td class="px-4 py-3 text-xs">{{ $pn->tanggal }}</td>
                    <td class="px-4 py-3 font-medium">{{ $pn->pemasok->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs">
                        @foreach($pn->details as $d)
                            <div>{{ $d->barang->nama ?? $d->kode_barang }}: Faktur {{ $d->jumlah_faktur }} (Baik {{ $d->jumlah_baik }}, Rusak {{ $d->jumlah_rusak }})</div>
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
                    <td class="px-4 py-3 text-center text-xs">
                        @if($pn->status_bayar === 'tunai')
                            <span class="inline-block bg-emerald-600 text-white rounded px-2 py-0.5 text-[11px] font-medium">Lunas (Tunai)</span>
                        @else
                            <span class="inline-block bg-amber-400 text-black rounded px-2 py-0.5 text-[11px] font-medium">Utang</span>
                            @if($pn->jatuh_tempo)
                                <div class="text-neutral-500 mt-0.5">JT: {{ $pn->jatuh_tempo }}</div>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-xs text-neutral-500">Belum ada data penerimaan barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    function toggleJatuhTempo() {
        const status = document.getElementById('status_bayar').value;
        const wrap = document.getElementById('wrap_jatuh_tempo');
        const input = document.getElementById('jatuh_tempo');
        if (status === 'utang') {
            wrap.classList.remove('opacity-50');
            input.disabled = false;
        } else {
            wrap.classList.add('opacity-50');
            input.disabled = true;
            input.value = '';
        }
    }
    toggleJatuhTempo();
</script>
@endsection