@extends('layouts.app')

@section('title', 'Struk Transaksi | Sinar Mart')

@section('content')
<div class="max-w-sm mx-auto">
    <div class="border border-neutral-300 rounded-lg p-6 bg-white font-mono text-xs text-black space-y-3">
        <div class="text-center border-b border-dashed border-neutral-400 pb-3">
            <p class="font-bold text-sm">TOKO SINAR MART</p>
            <p>Jl. Mawar No. 12, Kota Contoh</p>
        </div>

        <div class="space-y-1 border-b border-dashed border-neutral-400 pb-3">
            <div>No     : {{ $transaksi->no_transaksi }}</div>
            <div>Tgl    : {{ $transaksi->waktu }}</div>
            <div>Kasir  : {{ $transaksi->shift->kasir->nama ?? '-' }}</div>
            <div>Metode : {{ strtoupper($transaksi->metode_bayar) }} ({{ strtoupper($transaksi->status) }})</div>
            @if($transaksi->metode_bayar !== 'tunai')
                <div>Ref    : {{ $transaksi->kunci_idempoten }}</div>
            @endif
        </div>

        <div class="space-y-1.5 border-b border-dashed border-neutral-400 pb-3">
            @foreach($transaksi->details as $d)
                <div>
                    <div>{{ $d->barang->nama ?? $d->kode_barang }}</div>
                    <div class="flex justify-between">
                        <span>{{ $d->jumlah }} x {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                        <span>{{ number_format($d->jumlah * $d->harga_satuan, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-1">
            <div class="flex justify-between">
                <span>Subtotal</span>
                <span>{{ number_format($transaksi->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaksi->diskon > 0)
                <div class="flex justify-between">
                    <span>Diskon 5%</span>
                    <span>-{{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between font-bold text-sm pt-1">
                <span>TOTAL</span>
                <span>{{ number_format($transaksi->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Bayar</span>
                <span>{{ number_format($transaksi->nominal_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kembali</span>
                <span>{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center border-t border-dashed border-neutral-400 pt-3">
            Terima kasih, selamat belanja
        </div>
    </div>

    <div class="mt-4 flex justify-center gap-3">
        <button type="button" onclick="window.print()" class="border border-neutral-300 rounded-md px-4 py-2 text-xs font-medium text-black hover:bg-neutral-100 cursor-pointer">
            Cetak Struk
        </button>
        <a href="{{ route('kasir.transaksi.index') }}" class="bg-black text-white rounded-md px-4 py-2 text-xs font-medium hover:bg-neutral-800">
            Transaksi Baru
        </a>
    </div>
</div>
@endsection