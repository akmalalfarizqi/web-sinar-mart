<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-sinar-mart-black.png') }}">
<body class="bg-neutral-50 text-neutral-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white border border-neutral-200 rounded-lg p-8 max-w-md w-full text-center">
        <p class="text-xs font-medium uppercase tracking-widest text-neutral-500">Kode 403</p>
        <h1 class="text-xl font-semibold text-black mt-2">Akses Ditolak</h1>
        <p class="text-sm text-neutral-700 mt-3">
            Akses Ditolak: Anda tidak memiliki wewenang untuk membuka modul ini.
        </p>
        <div class="mt-6">
            <a href="{{ url()->previous() }}" class="inline-block rounded-md bg-black text-white text-xs font-medium px-5 py-2.5 hover:bg-neutral-800 transition-colors">
                Kembali
            </a>
        </div>
    </div>
</body>
</html>