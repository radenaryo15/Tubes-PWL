@extends('layouts.app')

@section('title', 'Pesanan & Riwayat Orderan - PesanKu')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                {{ $tab === 'riwayat' ? 'Riwayat Orderan' : ($tab === 'aktif' ? 'Pesanan Aktif' : 'Semua Pesanan') }}
            </h1>
            <p class="text-sm text-gray-600">
                @if (auth()->user()->role === 'admin')
                    Kelola verifikasi, proses, pembatalan, dan riwayat transaksi pelanggan.
                @else
                    Pantau status pesanan aktif dan lihat riwayat transaksi kamu.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('web.orders', ['tab' => 'aktif']) }}"
               class="px-3.5 py-2 rounded-lg border transition {{ $tab === 'aktif' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-amber-50' }}">
                Pesanan Aktif ({{ $aktifCount }})
            </a>
            <a href="{{ route('web.orders', ['tab' => 'riwayat']) }}"
               class="px-3.5 py-2 rounded-lg border transition {{ $tab === 'riwayat' ? 'bg-green-700 text-white border-green-700' : 'bg-white text-gray-700 border-gray-300 hover:bg-green-50' }}">
                Riwayat Orderan ({{ $riwayatCount }})
            </a>
            <a href="{{ route('web.orders', ['tab' => 'semua']) }}"
               class="px-3.5 py-2 rounded-lg border transition {{ $tab === 'semua' ? 'bg-red-700 text-white border-red-700' : 'bg-white text-gray-700 border-gray-300 hover:bg-red-50' }}">
                Semua ({{ $semuaCount }})
            </a>
        </div>
    </div>

    {{-- Bar pencarian & filter status --}}
    <form action="{{ route('web.orders') }}" method="GET"
          class="bg-white rounded-xl border border-gray-200 p-4 mb-5 shadow-sm flex flex-wrap items-center gap-3 text-xs">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <input type="text" name="search" value="{{ $search }}"
               placeholder="{{ auth()->user()->role === 'admin' ? 'Cari no. order atau nama pelanggan...' : 'Cari no. order...' }}"
               class="flex-1 min-w-[200px] border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-red-200">

        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 bg-white">
            <option value="" {{ $statusFilter === '' ? 'selected' : '' }}>Semua status (sesuai tab)</option>
            <option value="menunggu" {{ $statusFilter === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="diproses" {{ $statusFilter === 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="dibatalkan" {{ $statusFilter === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-semibold px-4 py-2 rounded-lg">
            Filter
        </button>

        @if ($search !== '' || $statusFilter !== '')
            <a href="{{ route('web.orders', ['tab' => $tab]) }}"
               class="text-gray-600 hover:text-gray-900 font-semibold px-2 py-2 hover:underline">
                Reset
            </a>
        @endif
    </form>

    <div class="space-y-4">
        @forelse ($orders as $order)
            @php
                $statusClass = match ($order->status) {
                    'diproses' => 'bg-blue-100 text-blue-800',
                    'selesai' => 'bg-green-100 text-green-800',
                    'dibatalkan' => 'bg-red-100 text-red-700',
                    default => 'bg-yellow-100 text-yellow-800',
                };

                $paymentClass = match ($order->payment_status) {
                    'verified' => 'bg-green-100 text-green-800',
                    'rejected' => 'bg-red-100 text-red-700',
                    default => 'bg-amber-100 text-amber-800',
                };

                $paymentLabel = match ($order->payment_status) {
                    'verified' => 'Terverifikasi',
                    'rejected' => 'Ditolak',
                    default => 'Menunggu Verifikasi',
                };
            @endphp

            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-gray-100">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono font-bold text-gray-900">{{ $order->order_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($order->status) }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $paymentClass }}">
                                Pembayaran: {{ $paymentLabel }}
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $order->created_at?->format('d M Y, H:i') }} WIB
                            • Pelanggan: <strong class="text-gray-700">{{ $order->user->name ?? '-' }}</strong>
                        </div>
                    </div>

                    <div class="text-left sm:text-right">
                        <div class="text-xs text-gray-500">Total Pembayaran</div>
                        <div class="text-lg font-extrabold text-green-700">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="py-3">
                    <div class="text-xs font-semibold text-gray-700 mb-2">Rincian Menu</div>
                    <ul class="divide-y divide-gray-100 text-sm">
                        @foreach ($order->items as $item)
                            <li class="py-1.5 flex items-center justify-between gap-2">
                                <div>
                                    <span class="font-medium text-gray-900">{{ $item->product->name ?? 'Menu dihapus' }}</span>
                                    @if ($item->variant)
                                        <span class="text-xs text-gray-500">({{ $item->variant->name }})</span>
                                    @endif
                                    <div class="text-xs text-gray-500">
                                        {{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="font-semibold text-gray-800 whitespace-nowrap">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs text-gray-600">
                    <div class="space-y-1">
                        <div>
                            Pengiriman: <strong class="text-gray-800">{{ ucfirst($order->delivery_method) }}</strong>
                            • Metode Bayar: <strong class="text-gray-800">{{ strtoupper($order->payment_method) }}</strong>
                        </div>
                        @if ($order->notes)
                            <div>Catatan: <span class="italic text-gray-800">{{ $order->notes }}</span></div>
                        @endif
                        @if ($order->verifier)
                            <div>
                                {{ $order->status === 'dibatalkan' ? 'Dibatalkan/ditangani oleh' : 'Diverifikasi oleh' }}:
                                <strong class="text-gray-800">{{ $order->verifier->name }}</strong>
                                @if ($order->verified_at)
                                    ({{ \Illuminate\Support\Carbon::parse($order->verified_at)->format('d M Y, H:i') }})
                                @endif
                            </div>
                        @endif
                    </div>

                    @if (auth()->user()->role === 'admin')
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($order->payment_status === 'pending' && $order->status === 'menunggu')
                                <form action="{{ route('web.orders.verify', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Verifikasi &amp; Proses
                                    </button>
                                </form>
                            @endif

                            @if ($order->status === 'diproses')
                                <form action="{{ route('web.orders.complete', $order) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-700 hover:bg-green-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        Tandai Selesai
                                    </button>
                                </form>
                            @endif

                            @if (in_array($order->status, ['menunggu', 'diproses'], true))
                                <form action="{{ route('web.orders.cancel', $order) }}" method="POST"
                                      onsubmit="return confirm('Batalkan pesanan {{ $order->order_number }}? Stok menu akan otomatis dikembalikan.')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                        {{ $order->status === 'menunggu' ? 'Tolak / Batal' : 'Batalkan' }}
                                    </button>
                                </form>
                            @endif

                            @if (in_array($order->status, ['selesai', 'dibatalkan'], true))
                                <form action="{{ route('web.orders.destroy', $order) }}" method="POST"
                                      onsubmit="return confirm('Hapus permanen riwayat pesanan {{ $order->order_number }}? Data tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="border border-red-300 bg-white hover:bg-red-600 hover:text-white text-red-700 text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        Hapus Riwayat
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-gray-200 p-8 text-center text-sm text-gray-500">
                @if ($search !== '' || $statusFilter !== '')
                    Tidak ada pesanan yang cocok dengan pencarian atau filter yang dipilih.
                @elseif ($tab === 'riwayat')
                    Belum ada riwayat orderan yang selesai atau dibatalkan.
                @elseif ($tab === 'aktif')
                    Tidak ada pesanan yang sedang aktif saat ini.
                @else
                    Belum ada transaksi pesanan.
                @endif

                @if (auth()->user()->role === 'pelanggan')
                    <div class="mt-3">
                        <a href="{{ route('web.home') }}" class="inline-block bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-4 py-2 rounded-lg">
                            Pesan Menu Sekarang
                        </a>
                    </div>
                @endif
            </div>
        @endforelse
    </div>
@endsection
