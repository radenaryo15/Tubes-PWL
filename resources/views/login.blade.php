@extends('layouts.app')

@section('title', 'Login - PesanKu')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Masuk ke PesanKu</h1>
        <p class="text-xs text-gray-500 mb-5">Gunakan akun terdaftar atau tombol masuk cepat untuk demo presentasi.</p>

        <form action="{{ route('web.login.post') }}" method="POST" class="space-y-4 text-sm mb-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" placeholder="admin@pesanku.id" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg">
                Login
            </button>
        </form>

        <p class="text-xs text-center text-gray-600 mb-5">
            Belum punya akun?
            <a href="{{ route('web.register') }}" class="text-red-700 font-semibold hover:underline">Daftar Akun Baru</a>
        </p>

        <div class="border-t border-gray-100 pt-4">
            <p class="text-xs font-semibold text-gray-600 mb-3">Masuk Cepat (Demo Presentasi):</p>
            <div class="space-y-2">
                @foreach ($demoUsers as $demoUser)
                    <form action="{{ route('web.quick-login', $demoUser) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-between px-3 py-2 rounded-lg border border-gray-200 hover:bg-amber-50 text-xs">
                            <span class="font-semibold">{{ $demoUser->name }}</span>
                            <span class="px-2 py-0.5 rounded-full {{ $demoUser->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($demoUser->role) }}
                            </span>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
@endsection