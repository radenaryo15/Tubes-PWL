@extends('layouts.app')

@section('title', 'Kelola Produk & Stok - Admin PesanKu')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Kelola Menu & Inventaris Stok (CRUD)</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h2 class="text-lg font-bold mb-4">Tambah Menu Baru</h2>
            <form action="{{ route('web.admin.products.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input type="text" name="name" placeholder="Contoh: Paket Geprek Mozzarella" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" min="0" value="20000" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Stok Awal</label>
                        <input type="number" name="stock" min="0" value="25" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Varian Awal (Opsional)</label>
                        <input type="text" name="variant_name" placeholder="Level 3 Pedas" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Tambahan Harga</label>
                        <input type="number" name="variant_price" min="0" value="0" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>
                </div>
                <button type="submit" class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg">
                    Simpan Menu
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-5 shadow-sm overflow-x-auto">
            <h2 class="text-lg font-bold mb-4">Daftar Menu (Tampil, Update, Hapus & Restock)</h2>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                        <th class="p-3">Menu</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Restock</th>
                        <th class="p-3">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($products as $product)
                        <tr>
                            <td class="p-3">
                                <div class="font-semibold">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $product->category->name ?? '-' }} •
                                    <span class="{{ $product->is_active ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </td>
                            <td class="p-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="p-3 font-bold {{ $product->stock <= 5 ? 'text-red-600' : 'text-green-700' }}">
                                {{ $product->stock }}
                            </td>
                            <td class="p-3">
                                <form action="{{ route('web.admin.products.restock', $product) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="add_stock" value="10" min="1" class="w-16 border border-gray-300 rounded-lg px-2 py-1 text-xs">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-2.5 py-1 rounded-lg">
                                        +Stok
                                    </button>
                                </form>
                            </td>
                            <td class="p-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('web.admin.products.edit', $product) }}"
                                       class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium px-2.5 py-1 rounded-lg">
                                        Edit
                                    </a>
                                    <form action="{{ route('web.admin.products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus menu {{ $product->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-2.5 py-1 rounded-lg">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm overflow-x-auto">
        <h2 class="text-lg font-bold mb-4">Log Mutasi Stok Terbaru (<code>stock_logs</code>)</h2>
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                    <th class="p-3">Waktu</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Perubahan</th>
                    <th class="p-3">Keterangan</th>
                    <th class="p-3">Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($stockLogs as $log)
                    <tr>
                        <td class="p-3 text-gray-500">{{ $log->created_at?->format('d M Y H:i') }}</td>
                        <td class="p-3 font-medium">
                            {{ $log->product->name ?? '-' }}
                            @if ($log->variant)
                                <span class="text-gray-500">({{ $log->variant->name }})</span>
                            @endif
                        </td>
                        <td class="p-3 font-bold {{ $log->quantity_change > 0 ? 'text-green-700' : 'text-red-600' }}">
                            {{ $log->quantity_change > 0 ? '+' . $log->quantity_change : $log->quantity_change }}
                        </td>
                        <td class="p-3">{{ $log->reason }}</td>
                        <td class="p-3">{{ $log->user->name ?? 'Sistem' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
