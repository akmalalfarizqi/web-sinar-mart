<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Sinar Mart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<link rel="icon" type="image/png" href="{{ asset('assets/img/favicon-sinar-mart-black.png.png') }}">
<body class="bg-neutral-50 text-neutral-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white border border-neutral-200 rounded-lg p-8 max-w-sm w-full">
        <div class="text-center mb-6">
            <img src="{{ asset('assets/img/sinar-mart-black.png') }}" alt="Sinar Mart" class="h-30 mx-auto mb-3 object-contain">
            <h1 class="text-lg font-semibold tracking-tight text-black">Masuk ke Sinar Mart</h1>
            <p class="text-xs text-neutral-500 mt-1">Sistem Inventaris serta Kasir (POS)</p>
        </div>

        @error('login')
            <div class="mb-4 rounded-md bg-red-50 px-3 py-2 text-xs font-medium text-red-700">
                {{ $message }}
            </div>
        @enderror

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-xs font-medium text-neutral-700 mb-1">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    class="w-full rounded-md border border-neutral-300 px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-neutral-700 mb-1">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded-md border border-neutral-300 px-3 py-2 text-sm text-black focus:outline-none focus:border-black"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-black text-white text-sm font-medium py-2.5 hover:bg-neutral-800 transition-colors cursor-pointer"
            >
                Masuk
            </button>
        </form>
    </div>
</body>
</html>