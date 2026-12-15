@extends('layouts.app')

@section('title', 'Edit User - Admin PesanKu')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-gray-900">Edit User: {{ $user->name }}</h1>
            <a href="{{ route('web.admin.users') }}" class="text-xs text-gray-600 hover:underline">&larr; Kembali</a>
        </div>

        <form action="{{ route('web.admin.users.update', $user) }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Role / Hak Akses</label>
                <select name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    <option value="pelanggan" {{ $user->role === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('address', $user->address) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Password Baru (Kosongkan jika tidak diganti)</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
