@extends('layouts.app')

@section('title', 'Transaksi Kasir | Sinar Mart')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-xl font-semibold text-black">Transaksi Kasir (POS)</h1>
        <p class="text-xs text-neutral-500 mt-1">
            @if($shift)
                Shift aktif dibuka pada {{ $shift->waktu_buka }} (Modal: Rp{{ number_format($shift->modal_awal, 0, ',', '.') }})
            @else
                Belum ada shift terbuka. Silakan buka shift terlebih dahulu.
            @endif
        </p>
    </div>
    <a href="{{ route('kasir.shift.index') }}" class="border border-neutral-300 rounded-md px-4 py-2 text-xs font-medium text-black hover:bg-neutral-100 transition-colors">
        Kelola Shift
    </a>
</div>

@if(!$shift)
    <div class="border border-amber-400 rounded-lg p-6 bg-amber-50 text-sm text-black">
        Kasir wajib membuka shift sebelum melakukan transaksi penjualan.
        <a href="{{ route('kasir.shift.index') }}" class="ml-2 underline font-medium">Buka Shift Sekarang &rarr;</a>
    </div>
@else
    <form method="POST" action="{{ route('kasir.transaksi.tambah') }}" class="border border-neutral-200 rounded-lg p-4 mb-6 flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
        @csrf
        <div class="w-full sm:w-52">
            <label for="cari_barang" class="block text-xs font-medium text-neutral-700 mb-1">Cari Barang</label>
            <input
                type="text"
                id="cari_barang"
                oninput="filterBarang()"
                placeholder="Ketik kode / nama..."
                class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
            >
        </div>
        <div class="flex-1">
            <label for="kode_barang" class="block text-xs font-medium text-neutral-700 mb-1">Pilih Barang</label>
            <select name="kode_barang" id="kode_barang" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                <option value="">-- Pilih Barang --</option>
                @foreach($barang as $b)
                    <option value="{{ $b->kode }}" data-cari="{{ strtolower($b->kode . ' ' . $b->nama) }}">
                        {{ $b->kode }} - {{ $b->nama }} (Rp{{ number_format($b->harga_jual, 0, ',', '.') }} | Stok: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="w-full sm:w-28">
            <label for="qty" class="block text-xs font-medium text-neutral-700 mb-1">Jumlah</label>
            <input type="number" id="qty" name="qty" min="1" value="1" required class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
        </div>
        <button type="submit" class="bg-black text-white rounded-md px-5 py-2.5 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
            + Tambah
        </button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 border border-neutral-200 rounded-lg overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-200 text-xs uppercase text-neutral-600">
                        <th class="px-4 py-3 font-medium">Barang</th>
                        <th class="px-4 py-3 font-medium text-right">Harga</th>
                        <th class="px-4 py-3 font-medium text-center">Qty</th>
                        <th class="px-4 py-3 font-medium text-right">Subtotal</th>
                        <th class="px-4 py-3 font-medium text-right">Hapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200">
                    @forelse($keranjang as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-black">{{ $item['nama'] }}</div>
                                <div class="text-xs font-mono text-neutral-500">{{ $item['kode'] }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <form method="POST" action="{{ route('kasir.transaksi.ubah', $item['kode']) }}" class="inline-flex items-center gap-1 m-0">
                                    @csrf
                                    <input type="number" name="qty" min="1" value="{{ $item['qty'] }}" class="w-16 border border-neutral-300 rounded-md px-2 py-1 text-xs text-center focus:outline-none focus:border-black">
                                    <button type="submit" class="border border-neutral-300 rounded-md px-2.5 py-1 text-[11px] text-black hover:bg-blue-600 hover:border-blue-600 hover:text-white transition-colors cursor-pointer">OK</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right font-medium">Rp{{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('kasir.transaksi.hapus', $item['kode']) }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center w-24 border border-neutral-300 rounded-md py-1 text-xs text-black hover:bg-red-600 hover:border-red-600 hover:text-white transition-colors cursor-pointer">
                                        Batal
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-xs text-neutral-500">Keranjang belanja masih kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border border-neutral-200 rounded-lg p-5 bg-white space-y-4 h-fit">
            <h2 class="text-sm font-semibold text-black border-b border-neutral-200 pb-2">Ringkasan Pembayaran</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-neutral-600">Subtotal</span>
                    <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-600">Diskon 5% (&gt; Rp100.000)</span>
                    <span>-Rp{{ number_format($diskon, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-semibold text-black border-t border-neutral-200 pt-2">
                    <span>Total Tagihan</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('kasir.transaksi.bayar') }}" class="space-y-3 pt-2 border-t border-neutral-200">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Metode Pembayaran</label>
                    <select name="metode_bayar" id="metode_bayar" onchange="toggleMetode()" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black bg-white focus:outline-none focus:border-black">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>

                <div id="wrap_tunai">
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Nominal Tunai Diterima (Rp)</label>
                    <input type="number" name="nominal_bayar" min="0" value="{{ (int)$total }}" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
                </div>

                <div id="wrap_ref" class="hidden">
                    <label class="block text-xs font-medium text-neutral-700 mb-1">Nomor Referensi QRIS / Transfer</label>
                    <input type="text" name="referensi" placeholder="Contoh: QRIS-20261206-01" class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black">
                </div>

                <button type="submit" class="w-full bg-black text-white rounded-md py-2.5 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
                    Proses Pembayaran &amp; Cetak Struk
                </button>
            </form>
        </div>
    </div>

    <script>
        function filterBarang() {
            const kata = document.getElementById('cari_barang').value.trim().toLowerCase();
            const select = document.getElementById('kode_barang');
            let firstMatch = '';

            for (const opt of select.options) {
                if (!opt.value) continue;
                const teks = opt.getAttribute('data-cari') || '';
                const cocok = kata === '' || teks.includes(kata);
                opt.hidden = !cocok;
                if (cocok && firstMatch === '') {
                    firstMatch = opt.value;
                }
            }
            select.value = kata !== '' ? firstMatch : '';
        }

        function toggleMetode() {
            const metode = document.getElementById('metode_bayar').value;
            document.getElementById('wrap_tunai').classList.toggle('hidden', metode !== 'tunai');
            document.getElementById('wrap_ref').classList.toggle('hidden', metode === 'tunai');
        }
    </script>
@endif
@endsection