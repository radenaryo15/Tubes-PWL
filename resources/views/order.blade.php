@extends('layouts.app')

@section('title', 'Daftar Pesanan - PesanKu')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Daftar Pesanan</h1>
            <p class="text-sm text-gray-600">Pantau pesanan masuk dan status verifikasi pembayaran.</p>
        </div>
        <a href="{{ route('web.home') }}" class="bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-800">
            + Buat Pesanan Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                    <th class="p-3.5">No. Pesanan</th>
                    <th class="p-3.5">Pelanggan</th>
                    <th class="p-3.5">Rincian Menu</th>
                    <th class="p-3.5">Total</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5">Aksi Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="p-3.5 font-mono text-xs font-semibold">{{ $order->order_number }}</td>
                        <td class="p-3.5">
                            <div class="font-medium">{{ $order->user->name ?? '-' }}</div>
                            <div class="text-xs text-gray-500">{{ ucfirst($order->delivery_method) }} • {{ strtoupper($order->payment_method) }}</div>
                        </td>
                        <td class="p-3.5">
                            <ul class="space-y-1 text-xs">
                                @foreach ($order->items as $item)
                                    <li>
                                        <strong>{{ $item->quantity }}x</strong> {{ $item->product->name ?? 'Produk' }}
                                        @if ($item->variant)
                                            <span class="text-gray-500">({{ $item->variant->name }})</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="p-3.5 font-bold text-green-700">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="p-3.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $order->payment_status === 'verified' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($order->status) }} ({{ $order->payment_status }})
                            </span>
                        </td>
                        <td class="p-3.5">
                            @if ($order->payment_status !== 'verified')
                                <form action="{{ route('web.orders.verify', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg">
                                        Verifikasi & Proses
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400">Terverifikasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection