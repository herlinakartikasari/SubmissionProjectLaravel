<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MatakuliahController;

Route::get('/', function () {
return view('welcome');
});
Route::get('/halo', function () {
return 'Halo, selamat datang di Laravel 13!';
});
// Arrow function (lebih ringkas)
Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));


// Parameter wajib
Route::get('/profil/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});


// Parameter opsional
Route::get('/kategori/{nama?}', function (?string $nama = 'semua') {
    return "Menampilkan kategori: {$nama}";
});


// Lebih dari satu parameter
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {
    return "Kelas {$kode}, NIM {$nim}";
});

Route::get('/artikel/{id}', function (int $id) {
return "Artikel nomor {$id}";
})->whereNumber('id');
Route::get('/pengguna/{username}', function (string $username) {
return "Pengguna: {$username}";
})->whereAlpha('username');
Route::get('/kode/{kode}', function (string $kode) {
return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');


// Route::view tidak memerlukan closure
Route::view('/tentang', 'tentang')->name('tentang');
Route::get('/kontak', function () {
return view('kontak', ['email' => 'info@kampus.ac.id']);
})->name('kontak');


Route::prefix('admin')->name('admin.')->group(function () {
Route::get('/dashboard', fn () => 'Dashboard Admin')
->name('dashboard'); // URL: /admin/dashboard, nama: admin.dashboard

Route::get('/pengaturan', fn () => 'Pengaturan Admin')
->name('pengaturan'); // URL: /admin/pengaturan, nama: admin.pengaturan
});


// Route praktikum mahasiswa
Route::get('/profil', [MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.daftar');

Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail'])
    ->name('mahasiswa.detail');


Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.show');

Route::resource('produk', ProdukController::class);

Route::get('/products', [ProdukController::class, 'index']);

Route::get('/products/{id}', 
function ($id) {
    return'Produk #'. $id;
});
// /Products/42
// →$id =42 
Route::get('/user/{name?}', function ($name = 'Guest') {
    return 'Nama: ' . $name;
});

Route::get('/user/{id}', function ($id) {
    return 'User ID: ' . $id;
})->whereNumber('id');

Route::get('/products/{id}', function ($id) {
    return 'Produk ID: ' . $id;
})->name('product.show');


Route::redirect('/beranda', '/');
// Dieksekusi bila tidak ada route yang cocok (letakkan paling bawah)
Route::fallback(function () {
return response('Halaman tidak ditemukan (kustom).', 404);
});

/*
//jurusan menjalankan method index untuk menampilkan daftar jurusan.
Route::get('/jurusan/{id}', [JurusanController::class, 'show']);*/
//jurusan/create menjalankan method create untuk menampilkan formulir.
Route::get('/jurusan', [JurusanController::class, 'index'])
->name('jurusan.index');
Route::get('/jurusan/create', [JurusanController::class, 'create'])
->name('jurusan.create');
//jurusan menjalankan method store untuk menerima dan menyimpan data dari formulir.
Route::post('/jurusan', [JurusanController::class, 'store'])
->name('jurusan.store');
Route::resource('jurusan', JurusanController::class);
//name() memberikan nama route agar pemanggilan alamat lebih mudah menggunakan route().
Route::get('jurusan/{jurusan}/edit', [JurusanController::class, 'edit'])
->name('jurusan.edit');
Route::put('jurusan/{jurusan}', [JurusanController::class, 'update'])
->name('jurusan.update');

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

Route::get('/', fn() => redirect('/inner'));
Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
});