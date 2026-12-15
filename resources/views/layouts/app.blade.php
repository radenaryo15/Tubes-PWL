<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PesanKu - UMKM Ayam Geprek')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50/40 text-gray-800 min-h-screen flex flex-col">
    <nav class="bg-red-700 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('web.home') }}" class="text-xl font-bold tracking-wide">
                PesanKu <span class="text-amber-300 font-normal text-sm">| Ayam Geprek UMKM</span>
            </a>
            <div class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('web.home') }}" class="hover:text-amber-200 transition">Katalog Menu</a>
                <a href="{{ route('web.orders') }}" class="hover:text-amber-200 transition">Daftar Pesanan</a>
                <a href="{{ route('web.about') }}" class="hover:text-amber-200 transition">About Us</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        //tes
        @if (session('error'))
            <div class="mb-6 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} PesanKu — Sistem Pemesanan Online UMKM Ayam Geprek
    </footer>
</body>
</html>