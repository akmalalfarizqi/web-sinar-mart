@extends('layouts.app')

@section('title', isset($barang) ? 'Ubah Barang | Sinar Mart' : 'Tambah Barang - Sinar Mart')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('gudang.barang.index') }}" class="text-xs text-neutral-500 hover:text-black">&larr; Kembali ke Data Barang</a>
        <h1 class="text-xl font-semibold text-black mt-2">
            {{ isset($barang) ? 'Ubah Data Barang' : 'Tambah Barang Baru' }}
        </h1>
    </div>

    @if($errors->any())
        <div class="mb-5 border border-black rounded-md bg-neutral-100 px-4 py-3 text-xs text-black">
            <p class="font-medium mb-1">Periksa kembali isian berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ isset($barang) ? route('gudang.barang.update', $barang->kode) : route('gudang.barang.store') }}" class="border border-neutral-200 rounded-lg p-6 space-y-4">
        @csrf
        @if(isset($barang))
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Kode Barcode</label>
                <input
                    type="text"
                    name="kode"
                    value="{{ old('kode', $barang->kode ?? '') }}"
                    {{ isset($barang) ? 'readonly' : 'required' }}
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-black {{ isset($barang) ? 'bg-neutral-100 text-neutral-500' : 'bg-white text-black' }}"
                >
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Nama Barang</label>
                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $barang->nama ?? '') }}"
                    required
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Kategori</label>
                <input
                    type="text"
                    name="kategori"
                    value="{{ old('kategori', $barang->kategori ?? '') }}"
                    required
                    placeholder="Contoh: Sembako, Minuman"
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Satuan</label>
                <input
                    type="text"
                    name="satuan"
                    value="{{ old('satuan', $barang->satuan ?? '') }}"
                    required
                    placeholder="Contoh: Pcs, botol, kantong"
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Harga Beli (Rp)</label>
                <input
                    type="number"
                    name="harga_beli"
                    value="{{ old('harga_beli', isset($barang) ? (int)$barang->harga_beli : '') }}"
                    required
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Harga Jual (Rp)</label>
                <input
                    type="number"
                    name="harga_jual"
                    value="{{ old('harga_jual', isset($barang) ? (int)$barang->harga_jual : '') }}"
                    required
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Stok</label>
                <input
                    type="number"
                    name="stok"
                    value="{{ old('stok', $barang->stok ?? 0) }}"
                    required
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Stok Minimum</label>
                <input
                    type="number"
                    name="stok_minimum"
                    value="{{ old('stok_minimum', $barang->stok_minimum ?? 0) }}"
                    required
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
        </div>

        @if(isset($barang))
            <div>
                <label class="block text-xs font-medium text-neutral-700 mb-1">Alasan Perubahan (Opsional)</label>
                <input
                    type="text"
                    name="alasan_ubah"
                    value="{{ old('alasan_ubah') }}"
                    placeholder="Dicatat ke jejak perubahan bila harga berubah"
                    class="w-full border border-neutral-300 rounded-md px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>
        @endif

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="bg-black text-white rounded-md px-5 py-2 text-xs font-medium hover:bg-neutral-800 transition-colors cursor-pointer">
                Simpan
            </button>
            <a href="{{ route('gudang.barang.index') }}" class="border border-neutral-300 rounded-md px-5 py-2 text-xs font-medium text-black hover:bg-neutral-100 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection