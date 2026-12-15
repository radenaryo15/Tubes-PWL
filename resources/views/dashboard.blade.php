@extends('layouts.app')

@section('title', 'Dashboard - PesanKu')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard Sistem PesanKu</h1>
            <p class="text-sm text-gray-600">
                Ringkasan data operasional menu, transaksi pesanan, dan pengguna terdaftar.
            </p>
        </div>
        @if (auth()->check() && auth()->user()->role === 'admin')
            <div class="flex gap-2">
                <a href="{{ route('web.admin.products') }}" class="bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                    + Kelola Produk
                </a>
                <a href="{{ route('web.admin.users') }}" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                    Kelola User
                </a>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Total Menu</div>
            <div class="text-2xl font-extrabold text-gray-900 mt-1">{{ $totalProducts }}</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Total Pesanan</div>
            <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ $totalOrders }}</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Menunggu Verifikasi</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pendingOrders }}</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Pendapatan Terverifikasi</div>
            <div class="text-xl font-extrabold text-green-700 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <div class="text-xs text-gray-500 font-medium">Pengguna Terdaftar</div>
            <div class="text-2xl font-extrabold text-purple-700 mt-1">{{ $totalUsers }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-5 shadow-sm overflow-x-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-gray-900">5 Pesanan Terbaru</h2>
                <a href="{{ route('web.orders') }}" class="text-xs text-red-700 font-semibold hover:underline">Lihat Semua &rarr;</a>
            </div>
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                        <th class="p-3">No. Order</th>
                        <th class="p-3">Pelanggan</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="p-3 font-mono font-semibold">{{ $order->order_number }}</td>
                            <td class="p-3">{{ $order->user->name ?? '-' }}</td>
                            <td class="p-3 font-bold text-green-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-full {{ $order->payment_status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <h2 class="text-base font-bold text-gray-900 mb-4">Peringatan Stok Menipis (&le; 15)</h2>
            <ul class="divide-y divide-gray-100 text-xs">
                @forelse ($lowStockProducts as $item)
                    <li class="py-2.5 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $item->name }}</div>
                            <div class="text-gray-500">{{ $item->category->name ?? '-' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-bold {{ $item->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                            Sisa {{ $item->stock }}
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-center text-gray-500">Semua stok menu dalam kondisi aman.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
