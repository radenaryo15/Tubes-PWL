@extends('layouts.app')

@section('title', 'About Us - PesanKu')

@section('content')
    <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 shadow-sm max-w-3xl mx-auto">
        <span class="text-xs font-semibold uppercase tracking-wider text-red-700">Tentang UMKM Kami</span>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-1 mb-4">PesanKu — Ayam Geprek Spesial Sambal Korek</h1>
        <p class="text-gray-600 leading-relaxed mb-4">
            <strong>PesanKu</strong> adalah platform pemesanan online untuk UMKM Ayam Geprek yang memudahkan pelanggan memesan paket geprek, memilih tingkat kepedasan, serta memantau status pesanan secara real-time tanpa perlu mengantre lama di outlet.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-gray-100 text-sm">
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Alamat Outlet</h3>
                <p class="text-gray-600">Jl. Raya Cibeber No. 10, Cimahi</p>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Jam Operasional</h3>
                <p class="text-gray-600">Setiap Hari, 10.00 – 21.00 WIB</p>
            </div>
        </div>
    </div>
@endsection