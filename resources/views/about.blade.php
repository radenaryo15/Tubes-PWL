@extends('layouts.app')

@section('title', 'About Us - Tim Pengembang PesanKu')

@section('content')
    <div class="bg-white rounded-2xl border border-gray-200 p-6 md:p-8 shadow-sm mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-red-700">Tentang Aplikasi</span>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mt-1 mb-3">PesanKu — Sistem Pemesanan Online UMKM Ayam Geprek</h1>
        <p class="text-gray-600 text-sm leading-relaxed">
            Aplikasi berbasis web yang dibangun menggunakan framework <strong>Laravel</strong> dan <strong>MySQL</strong> untuk digitalisasi katalog menu, pemesanan online dengan pemilihan tingkat kepedasan, verifikasi pembayaran, pencatatan mutasi stok otomatis (<code>stock_logs</code>), serta REST API terintegrasi.
        </p>
    </div>

    <div class="mb-4">
        <h2 class="text-xl font-bold text-gray-900">Tim Pengembang (Anggota Kelompok)</h2>
        <p class="text-sm text-gray-600">Daftar anggota kelompok dan profil masing-masing pengembang aplikasi PesanKu.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-red-700 text-white flex items-center justify-center text-2xl font-bold mb-4">
                MY
            </div>
            <h3 class="text-lg font-bold text-gray-900">Muhammad Yasar Alghifari</h3>
            <p class="text-xs font-mono text-red-700 font-semibold mt-0.5">NIM: 2550081110 • Kelas D</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                Fullstack Developer & Database
            </span>
            <p class="text-xs text-gray-600 mt-3 leading-relaxed">
                Merancang arsitektur database MySQL, relasi Eloquent
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-orange-600 text-white flex items-center justify-center text-2xl font-bold mb-4">
                RA
            </div>
            <h3 class="text-lg font-bold text-gray-900">Raden Muhammad Aryo Reynaldo</h3>
            <p class="text-xs font-mono text-red-700 font-semibold mt-0.5">NIM: 2550081095 • Kelas D</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                REST API v1, serta integrasi backend-frontend Laravel.
            </p>
            </span>
            <p class="text-xs text-gray-600 mt-3 leading-relaxed">
                Membangun Data base dan alur antara frontend dan beckend
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-amber-600 text-white flex items-center justify-center text-2xl font-bold mb-4">
                HM
            </div>
            <h3 class="text-lg font-bold text-gray-900">Hamid Aminudin</h3>
            <p class="text-xs font-mono text-red-700 font-semibold mt-0.5">NIM: 2550081107 • Kelas D</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                Membangun antar muka pengguna/tampilan untuk aplikasi 
            </span>
            <p class="text-xs text-gray-600 mt-3 leading-relaxed">
                Membuat tampilan web dan menghubungkan dengan backend menggunakan Laravel Blade Template
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-orange-600 text-white flex items-center justify-center text-2xl font-bold mb-4">
                MA
            </div>
            <h3 class="text-lg font-bold text-gray-900">Maheendra Alfarisis</h3>
            <p class="text-xs font-mono text-red-700 font-semibold mt-0.5">NIM: 2550081106 • Kelas D</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                Membangun antar muka pengguna/tampilan untuk aplikasi
            </p>
            </span>
            <p class="text-xs text-gray-600 mt-3 leading-relaxed">
                Merapihkan Tampilan web agar terlihat menarik dan mudah digunakan oleh pengguna
        </div>
    </div>
@endsection
