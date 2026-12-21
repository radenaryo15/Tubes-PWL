@extends('layouts.app')

@section('title', 'Edit Menu - Admin PesanKu')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-gray-900">Edit Menu: {{ $product->name }}</h1>
            <a href="{{ route('web.admin.products') }}" class="text-xs text-gray-600 hover:underline">&larr; Kembali</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('web.admin.products.update', $product) }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" min="0" value="{{ old('price', $product->price) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Stok</label>
                    <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Status Ketersediaan</label>
                <select name="is_active" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="1" {{ old('is_active', $product->is_active) ? 'selected' : '' }}>Aktif (Tampil di Katalog)</option>
                    <option value="0" {{ ! old('is_active', $product->is_active) ? 'selected' : '' }}>Nonaktif (Sembunyikan)</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
