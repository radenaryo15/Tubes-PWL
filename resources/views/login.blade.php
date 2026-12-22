@extends('layouts.app')

@section('title', 'Login - PesanKu')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Masuk ke Geprekku</h1>
        <p class="text-xs text-gray-500 mb-5">Masuk menggunakan email dan password akun yang terdaftar.</p>

        <form action="{{ route('web.login.post') }}" method="POST" class="space-y-4 text-sm mb-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" autocomplete="email"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label for="password" class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                <input id="password" type="password" name="password"
                       placeholder="••••••••" autocomplete="current-password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg transition">
                Login
            </button>
        </form>

        <p class="text-xs text-center text-gray-600">
            Belum punya akun?
            <a href="{{ route('web.register') }}" class="text-red-700 font-semibold hover:underline">Daftar Akun Baru</a>
        </p>
    </div>
@endsection
