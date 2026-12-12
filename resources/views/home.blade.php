@extends('layouts.app')

@section('title', 'Katalog Menu - PesanKu')

@section('content')
    <div class="bg-gradient-to-r from-red-700 to-orange-600 rounded-2xl p-6 md:p-8 text-white mb-8 shadow">
        <h1 class="text-2xl md:text-3xl font-bold mb-2">Ayam Geprek Krispi, Sambal Nampol!</h1>
        <p class="text-red-100 text-sm md:text-base max-w-2xl">
            Pilih menu favoritmu, atur level pedas sesuai selera, dan pesan langsung tanpa antre.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-6">
        <a href="{{ route('web.home') }}"
           class="px-4 py-1.5 rounded-full text-sm font-medium {{ !request('category') ? 'bg-red-700 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}">
            Semua Menu
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('web.home', ['category' => $category->slug]) }}"
               class="px-4 py-1.5 rounded-full text-sm font-medium {{ request('category') === $category->slug ? 'bg-red-700 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($products as $product)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700">
                            {{ $product->category->name ?? 'Menu' }}
                        </span>
                        <span class="text-xs text-gray-500">Stok: <strong>{{ $product->stock }}</strong></span>
                    </div>

                    <h2 class="text-lg font-bold text-gray-900 mb-1">{{ $product->name }}</h2>
                    <p class="text-sm text-gray-600 mb-3">{{ $product->description }}</p>

                    <div class="text-xl font-extrabold text-green-700 mb-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                </div>

                <form action="{{ route('web.orders.store') }}" method="POST" class="border-t border-gray-100 pt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @if ($product->variants->count() > 0)
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Pilih Level / Varian</label>
                            <select name="product_variant_id" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                @foreach ($product->variants as $variant)
                                    <option value="{{ $variant->id }}">
                                        {{ $variant->name }}
                                        @if ($variant->additional_price > 0)
                                            (+Rp {{ number_format($variant->additional_price, 0, ',', '.') }})
                                        @endif
                                        - Stok: {{ $variant->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Pengambilan</label>
                            <select name="delivery_method" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                <option value="pickup">Ambil Sendiri</option>
                                <option value="delivery">Delivery</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Pembayaran</label>
                            <select name="payment_method" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer</option>
                                <option value="cash">Tunai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Catatan</label>
                            <input type="text" name="notes" placeholder="Opsional..."
                                   class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg text-sm transition">
                        Pesan Sekarang
                    </button>
                </form>
            </div>
        @empty
            <p class="text-gray-500 col-span-3">Belum ada produk aktif di database.</p>
        @endforelse
    </div>
@endsection