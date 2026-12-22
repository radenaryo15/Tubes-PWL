@extends('layouts.app')

@section('title', 'Katalog Menu - Geprekku')

@php
    $menuImages = [
        'paket ayam geprek sambal korek' => 'images/menu/ayam-geprek-ori.jpg',
        'paket ayam geprek keju lumer' => 'images/menu/ayam-geprek-keju.jpg',
        'ayam geprek ala carte' => 'images/menu/ayam-geprek-alacarte.jpg',
        'tahu & tempe geprek' => 'images/menu/tahu-tempe.jpg',
        'es teh manis jumbo' => 'images/menu/esteh-jumbo.jpg',
    ];
@endphp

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
            @php
                $hasVariants = $product->variants->count() > 0;
                $firstAvailableVariantId = $product->variants->firstWhere('stock', '>', 0)?->id;
                $allVariantsEmpty = $hasVariants && $firstAvailableVariantId === null;
                $isOutOfStock = $product->stock <= 0 || $allVariantsEmpty;

                $productKey = strtolower(trim($product->name ?? ''));
                $imgPath = $menuImages[$productKey] ?? (!empty($product->image) ? $product->image : null);
            @endphp

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col justify-between {{ $isOutOfStock ? 'opacity-75' : '' }}">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-red-100 text-red-700">
                            {{ $product->category->name ?? 'Menu' }}
                        </span>

                        @if ($isOutOfStock)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700">
                                {{ $allVariantsEmpty && $product->stock > 0 ? 'Varian Habis' : 'Habis' }}
                            </span>
                        @elseif ($product->stock <= 5)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                Menipis: {{ $product->stock }}
                            </span>
                        @else
                            <span class="text-xs text-gray-500">
                                Stok: <strong class="text-gray-800">{{ $product->stock }}</strong>
                            </span>
                        @endif
                    </div>

                    <h2 class="text-lg font-bold text-gray-900 mb-1">{{ $product->name }}</h2>
                    <p class="text-sm text-gray-600 mb-3">{{ $product->description }}</p>

                    <div class="text-xl font-extrabold text-green-700 mb-3">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>

                    <div class="h-36 w-full overflow-hidden rounded-xl bg-amber-100">
                        @if ($imgPath)
                            <img src="{{ asset($imgPath) }}"
                                 alt="{{ $product->name }}"
                                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                 class="h-full w-full object-cover">
                        @endif
                        <div class="{{ $imgPath ? 'hidden' : 'flex' }} h-full w-full items-center justify-center text-xs text-amber-800">
                            Foto belum tersedia
                        </div>
                    </div>
                </div>

                <form action="{{ route('web.orders.store') }}" method="POST" class="border-t border-gray-100 pt-4 mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @if ($hasVariants)
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Pilih Level / Varian</label>
                            <select name="product_variant_id"
                                    {{ $isOutOfStock ? 'disabled' : '' }}
                                    class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm disabled:bg-gray-100 disabled:cursor-not-allowed">
                                @foreach ($product->variants as $variant)
                                    <option value="{{ $variant->id }}"
                                            {{ $variant->stock <= 0 ? 'disabled' : '' }}
                                            {{ $variant->id === $firstAvailableVariantId ? 'selected' : '' }}>
                                        {{ $variant->name }}
                                        @if ($variant->additional_price > 0)
                                            (+Rp {{ number_format($variant->additional_price, 0, ',', '.') }})
                                        @endif
                                        - {{ $variant->stock <= 0 ? 'Habis' : 'Stok: ' . $variant->stock }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}"
                                   {{ $isOutOfStock ? 'disabled' : '' }}
                                   class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm disabled:bg-gray-100 disabled:cursor-not-allowed" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Pengambilan</label>
                            <select name="delivery_method"
                                    {{ $isOutOfStock ? 'disabled' : '' }}
                                    class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm disabled:bg-gray-100 disabled:cursor-not-allowed">
                                <option value="pickup">Ambil Sendiri</option>
                                <option value="delivery">Delivery</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Pembayaran</label>
                            <select name="payment_method"
                                    {{ $isOutOfStock ? 'disabled' : '' }}
                                    class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm disabled:bg-gray-100 disabled:cursor-not-allowed">
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer</option>
                                <option value="cash">Tunai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Catatan</label>
                            <input type="text" name="notes" placeholder="Opsional..."
                                   {{ $isOutOfStock ? 'disabled' : '' }}
                                   class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm disabled:bg-gray-100 disabled:cursor-not-allowed">
                        </div>
                    </div>

                    @if ($isOutOfStock)
                        <button type="button" disabled
                                class="w-full bg-gray-300 text-gray-600 font-semibold py-2 rounded-lg text-sm cursor-not-allowed">
                            Stok Habis
                        </button>
                    @else
                        <button type="submit"
                                class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-2 rounded-lg text-sm transition">
                            Pesan Sekarang
                        </button>
                    @endif
                </form>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-gray-200 p-8 text-center text-sm text-gray-500">
                Belum ada menu tersedia pada kategori ini.
            </div>
        @endforelse
    </div>
@endsection