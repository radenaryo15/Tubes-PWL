@extends('layouts.app')

@section('title', 'Daftar Akun - PesanKu')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Buat Akun Baru</h1>
        <p class="text-xs text-gray-500 mb-5">Pilih peran akun (Pelanggan atau Admin) lalu lengkapi data di bawah.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('web.register.post') }}" method="POST" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Daftar Sebagai</label>
                <select name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-amber-50/50 font-medium" required>
                    <option value="pelanggan" {{ old('role') === 'pelanggan' ? 'selected' : '' }}>Pelanggan (Pesan Menu)</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Kelola Produk & Pesanan)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Muhammad Yasar" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                <textarea name="address" rows="2" placeholder="Alamat lengkap..." class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Password (min. 6 karakter)</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>

            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg mt-2">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-xs text-center text-gray-600 mt-4">
            Sudah punya akun?
            <a href="{{ route('web.login') }}" class="text-red-700 font-semibold hover:underline">Login di sini</a>
        </p>
    </div>
@endsection
