@extends('layouts.app')

@section('title', 'Kelola Produk & Stok - Admin PesanKu')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Kelola Menu & Inventaris Stok</h1>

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
                        <th class="p-3">Pengelolaan</th>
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

    {{-- === log mutasi stok terbaru === --}}
    <div id="log-mutasi" class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm overflow-x-auto">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Log Mutasi Stok (<code>stock_logs</code>)</h2>
                <p class="text-xs text-gray-500">Pisahkan mutasi otomatis dari pesanan pelanggan dengan riwayat ubah stok admin.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <a href="{{ route('web.admin.products') }}#log-mutasi"
                   class="px-3 py-1.5 rounded-lg border transition {{ $logFilter === 'semua' ? 'bg-red-700 text-white border-red-700' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                    Semua ({{ $totalLogCount }})
                </a>
                <a href="{{ route('web.admin.products', ['log' => 'pesanan']) }}#log-mutasi"
                   class="px-3 py-1.5 rounded-lg border transition {{ $logFilter === 'pesanan' ? 'bg-blue-700 text-white border-blue-700' : 'bg-white text-gray-700 border-gray-300 hover:bg-blue-50' }}">
                    Pesanan ({{ $pesananLogCount }})
                </a>
                <a href="{{ route('web.admin.products', ['log' => 'riwayat']) }}#log-mutasi"
                   class="px-3 py-1.5 rounded-lg border transition {{ $logFilter === 'riwayat' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-amber-50' }}">
                    Riwayat Stok ({{ $riwayatLogCount }})
                </a>
            </div>
        </div>

        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                    <th class="p-3">Waktu</th>
                    <th class="p-3">Jenis</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Perubahan</th>
                    <th class="p-3">Keterangan</th>
                    <th class="p-3">Oleh</th>
                    <th class="p-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($stockLogs as $log)
                    @php
                        $isPesanan = str_starts_with(strtolower($log->reason ?? ''), 'pesanan ');
                    @endphp
                    <tr>
                        <td class="p-3 text-gray-500 whitespace-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                        <td class="p-3 whitespace-nowrap">
                            @if ($isPesanan)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-100 text-blue-700">
                                    Pesanan
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                    Riwayat Stok
                                </span>
                            @endif
                        </td>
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
                        <td class="p-3 text-right whitespace-nowrap">
                            <form action="{{ route('web.admin.stock-logs.destroy', $log) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus permanen log mutasi stok ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs font-semibold text-red-700 border border-red-300 bg-white hover:bg-red-600 hover:text-white px-2.5 py-1 rounded-lg transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-gray-500">
                            Belum ada log untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
