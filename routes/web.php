
<?php
//test yassar

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;

// 1. Route mengembalikan string teks langsung
Route::get('/halo', function () {
    return 'Selamat datang di Praktikum Teknologi Web - Framework Laravel!';
});

// 2. Route mengembalikan data array dalam format JSON
Route::get('/info-kampus', function () {
    return [
        'universitas' => 'Universitas Jenderal Achmad Yani',
        'fakultas' => 'Fakultas Sains dan Informatika',
        'jurusan' => 'Informatika',
        'tahun' => 2024
    ];
});

// 3. Parameter wajib dengan constraint angka
Route::get('/mahasiswa/{nim}', function ($nim) {
    return "Profil Mahasiswa dengan NIM: " . htmlspecialchars($nim);
})->whereNumber('nim');

// 4. Parameter opsional dengan nilai default
Route::get('/salam/{nama?}', function ($nama = 'Mahasiswa') {
    return "Halo, Selamat Belajar " . htmlspecialchars($nama) . "!";
});

// 5. Named Route
Route::get('/tentang-laboratorium-web', function () {
    return 'Halaman Resmi Laboratorium Komputer dan Teknologi Web.';
})->name('lab.about');

// 6. Pengujian pemanggilan Named Route
Route::get('/uji-redirect', function () {
    return redirect()->route('lab.about');
});

// 7. Route Group Akademik
Route::prefix('akademik')->name('akademik.')->group(function () {

    Route::get('/jadwal', function () {
        return "Jadwal Perkuliahan Semester Berjalan";
    })->name('jadwal');

    Route::get('/krs', function () {
        return "Halaman Pengisian Kartu Rencana Studi (KRS)";
    })->name('krs');

    Route::get('/nilai', function () {
        return "Kartu Hasil Studi (KHS) dan Transkrip Nilai";
    })->name('nilai');

});

// 8. Route GET katalog dengan kategori dan ID buku
Route::get('/katalog/{kategori}/{id_buku}', function ($kategori, $id_buku) {
    return "Kategori Buku: " . htmlspecialchars($kategori)
        . "<br>ID Buku: " . htmlspecialchars($id_buku);
})->where([
    'kategori' => '[a-zA-Z-]+',
    'id_buku' => '[0-9]+'
]);

// 9. Route Group Pustakawan
Route::prefix('pustakawan')->group(function () {

    Route::get('/dashboard', function () {
        return "Halaman Dashboard Pustakawan";
    });

    Route::get('/sirkulasi', function () {
        return "Halaman Sirkulasi Pustakawan";
    });

    Route::get('/laporan', function () {
        return "Halaman Laporan Pustakawan";
    });

});

// Menampilkan daftar mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.index');

// Menampilkan form tambah mahasiswa
Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create'])
    ->name('mahasiswa.create');

// Memproses penyimpanan data mahasiswa
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
    ->name('mahasiswa.store');

    route::get('/dosen', [DosenController::class, 'index'])
    ->name('dosen.index');
    route::get('/dosen/tambah', [DosenController::class, 'create'])
    ->name('dosen.create');
    route::post('/dosen', [DosenController::class, 'store'])
    ->name('dosen.store');
