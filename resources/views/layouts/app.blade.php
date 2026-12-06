<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sinar Mart')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-sinar-mart-black.png') }}">
<body class="bg-white text-neutral-900 min-h-screen flex flex-col md:flex-row">
    <header class="md:hidden bg-neutral-950 text-white flex items-center justify-between px-4 py-3 border-b border-neutral-800">
        <img src="{{ asset('assets/img/sinar-mart-white.png') }}" alt="Sinar Mart" class="h-12 object-contain">
        <button
            type="button"
            aria-label="Buka Menu"
            onclick="document.getElementById('sidebar').classList.toggle('hidden')"
            class="border border-neutral-700 rounded-md p-2 text-white hover:bg-neutral-800 transition-colors cursor-pointer"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </header>

    <aside id="sidebar" class="hidden md:flex md:flex-col w-full md:w-64 bg-neutral-950 text-white shrink-0 justify-between">
        <div class="p-5">
            <div class="hidden md:flex md:justify-center mb-6 pb-4 border-b border-neutral-800">
                <img src="{{ asset('assets/img/sinar-mart-white.png') }}" alt="Sinar Mart" class="h-30 mx-auto object-contain">
            </div>

            <div class="mb-6 pb-4 border-b border-neutral-800">
                <p class="text-sm font-medium text-white">{{ Auth::user()->nama }}</p>
                <p class="text-xs text-neutral-400 uppercase tracking-wider mt-0.5">{{ str_replace('_', ' ', Auth::user()->peran) }}</p>
            </div>

            <nav class="space-y-1 text-sm">
                @php $peran = Auth::user()->peran; @endphp

                @if($peran === 'pemilik')
                    <a href="{{ url('/pemilik/dashboard') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/dashboard') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Dashboard</a>
                    <a href="{{ url('/gudang/barang') }}" class="block rounded-md px-3 py-2 {{ request()->is('gudang/barang*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Data Barang &amp; Harga</a>
                    <a href="{{ url('/gudang/pesanan') }}" class="block rounded-md px-3 py-2 {{ request()->is('gudang/pesanan*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Pesanan Restok</a>
                    <a href="{{ url('/pemilik/verifikasi') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/verifikasi*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Verifikasi Penerimaan</a>
                    <a href="{{ url('/pemilik/transaksi') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/transaksi*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Status Transaksi</a>
                    <a href="{{ url('/pemilik/retur') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/retur*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Persetujuan Retur</a>
                    <a href="{{ url('/pemilik/shift') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/shift*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Ringkasan Shift</a>
                    <a href="{{ url('/pemilik/laporan') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/laporan*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Laporan &amp; Laba</a>
                    <a href="{{ url('/pemilik/utang') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/utang*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Utang Pemasok</a>
                    <a href="{{ url('/pemilik/jejak') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemilik/jejak*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Jejak Perubahan</a>
                @endif

                @if($peran === 'admin_gudang')
                    <a href="{{ url('/gudang/barang') }}" class="block rounded-md px-3 py-2 {{ request()->is('gudang/barang*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Data Barang</a>
                    <a href="{{ url('/gudang/stok-menipis') }}" class="block rounded-md px-3 py-2 {{ request()->is('gudang/stok-menipis*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Stok Menipis</a>
                    <a href="{{ url('/gudang/pesanan') }}" class="block rounded-md px-3 py-2 {{ request()->is('gudang/pesanan*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Pesanan Restok</a>
                    <a href="{{ url('/gudang/penerimaan') }}" class="block rounded-md px-3 py-2 {{ request()->is('gudang/penerimaan*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Penerimaan Barang</a>
                @endif

                @if($peran === 'kasir')
                    <a href="{{ url('/kasir/transaksi') }}" class="block rounded-md px-3 py-2 {{ request()->is('kasir/transaksi*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Transaksi Kasir</a>
                    <a href="{{ url('/kasir/shift') }}" class="block rounded-md px-3 py-2 {{ request()->is('kasir/shift*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Buka / Tutup Shift</a>
                    <a href="{{ url('/kasir/retur') }}" class="block rounded-md px-3 py-2 {{ request()->is('kasir/retur*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Pengajuan Retur</a>
                @endif

                @if($peran === 'pemasok')
                    <a href="{{ url('/pemasok/pesanan') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemasok/pesanan*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Pesanan Restok</a>
                    <a href="{{ url('/pemasok/penerimaan') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemasok/penerimaan*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Status Penerimaan</a>
                    <a href="{{ url('/pemasok/pembayaran') }}" class="block rounded-md px-3 py-2 {{ request()->is('pemasok/pembayaran*') ? 'bg-white text-black font-medium' : 'text-neutral-300 hover:bg-neutral-900 hover:text-white' }}">Status Pembayaran</a>
                @endif
            </nav>
        </div>

        <div class="p-5 border-t border-neutral-800">
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="w-full border border-neutral-700 rounded-md text-neutral-200 text-xs py-2 hover:bg-red-600 hover:border-red-600 hover:text-white transition-colors cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-6 bg-white min-w-0">
        @if(session('sukses'))
            <div class="mb-4 border border-emerald-600 rounded-md bg-emerald-50 px-4 py-2.5 text-sm text-black">
                {{ session('sukses') }}
            </div>
        @endif

        @if(session('galat'))
            <div class="mb-4 border border-red-600 rounded-md bg-red-600 px-4 py-2.5 text-sm text-white">
                {{ session('galat') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>