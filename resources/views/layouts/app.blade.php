<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Geprekku - UMKM Ayam Geprek')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50/40 text-gray-800 min-h-screen flex flex-col">
    <nav class="bg-red-700 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('web.home') }}" class="flex items-center gap-3 text-xl font-bold tracking-wide">
    <img src="{{ asset('images/logo-geprekku.jpg') }}"
         alt="Logo Geprekku"
         class="h-10 w-10 rounded-full object-cover ring-2 ring-amber-300">
    <span>Geprekku <span class="text-amber-300 font-normal text-sm">| Ayam Geprek UMKM</span></span>
    </a>

            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="{{ route('web.home') }}" class="hover:text-amber-200 transition">Katalog Menu</a>

                @if (auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('web.dashboard') }}" class="hover:text-amber-200 transition">Dashboard</a>
                @endif

                <a href="{{ route('web.orders') }}" class="hover:text-amber-200 transition">Pesanan</a>

                @if (auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('web.admin.products') }}" class="hover:text-amber-200 transition text-amber-200 font-semibold">
                        Kelola Produk
                    </a>
                    <a href="{{ route('web.admin.users') }}" class="hover:text-amber-200 transition text-amber-200 font-semibold">
                        Kelola User
                    </a>
                @endif

                <a href="{{ route('web.about') }}" class="hover:text-amber-200 transition">About Us</a>

                @auth
                    <div class="flex items-center gap-2.5 pl-3 border-l border-red-500">
                        <span class="text-xs bg-red-800 px-2.5 py-1 rounded-full">
                            {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                        </span>
                        <form action="{{ route('web.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs bg-white text-red-700 font-semibold px-3 py-1 rounded-lg hover:bg-amber-100">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('web.login') }}" class="bg-amber-400 text-red-950 font-semibold px-3.5 py-1.5 rounded-lg hover:bg-amber-300 transition">
                        Login / Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} Geprekku — Sistem Pemesanan Online UMKM Ayam Geprek
    </footer>
</body>
</html>
