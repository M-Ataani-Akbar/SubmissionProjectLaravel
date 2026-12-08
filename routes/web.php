<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\PeminjamanController;
Route::get('/', function () {
return view('welcome');
});
Route::get('/sapa', function () {
return 'Selamat datang di Aplikasi Perpustakaan Kampus!';
});
// Arrow function (lebih ringkas)
Route::get('/tanggal', fn () => now()->translatedFormat('l, d F Y'));
// Mengembalikan data JSON
Route::get('/info', fn () => [
'aplikasi' => 'Perpustakaan Kampus',
'versi' => '1.0',
'framework' => 'Laravel 13',
]);
// Parameter wajib
Route::get('/anggota/{nama}', function (string $nama) {
return "Anggota perpustakaan: {$nama}";
});
// Parameter opsional (beri nilai default)
Route::get('/rak/{genre?}', function (?string $genre = 'umum') {
return "Menampilkan rak buku genre: {$genre}";
});
// Lebih dari satu parameter
Route::get('/buku/{kategori}/tahun/{tahun}', function (string $kategori, int
$tahun) {
return "Buku kategori {$kategori} terbitan tahun {$tahun}";
});
//Pembatasan parameter (constraint)
Route::get('/peminjaman/{id}', function (int $id) {
return "Detail peminjaman nomor {$id}";
})->whereNumber('id');
Route::get('/penulis/{nama}', function (string $nama) {
return "Penulis: {$nama}";
})->whereAlpha('nama');
Route::get('/isbn/{isbn}', function (string $isbn) {
return "ISBN: {$isbn}";
})->where('isbn', '[0-9]{13}');
Route::get('/status/{status}', function (string $status) {
return "Status peminjaman: {$status}";
})->whereIn('status', ['dipinjam', 'dikembalikan', 'terlambat']);

//3.4 Route langsung ke View dan Named Route
// Route::view tidak memerlukan closure
Route::view('/layanan', 'layanan')->name('layanan');
Route::get('/bantuan', function () {
return view('bantuan', ['telepon' => '(024) 1234567']);
})->name('bantuan');

//3.5 Route Group dan Prefix
Route::prefix('petugas')->name('petugas.')->group(function () {
Route::get('/beranda', fn () => 'Beranda Petugas')
->name('beranda'); // URL: /petugas/beranda, nama: petugas.beranda
Route::get('/laporan', fn () => 'Laporan Peminjaman')
->name('laporan'); // URL: /petugas/laporan, nama: petugas.laporan
Route::get('/anggota/{id}', function (int $id) {
    return "Detail anggota dengan ID: {$id}";
})->name('anggota');
});
//3.6 Redirect dan Fallback
Route::redirect('/home', '/');
// Redirect permanen (kode 301)
Route::permanentRedirect('/katalog-lama', '/info');

/*Uji pada browser: /home (diarahkan ke /), /katalog-lama (diarahkan ke /info), dan /halaman-bebas
(tampil pesan fallback).*/


Route::get('/profil', [MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.show');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.index');

Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show'])
    ->name('mahasiswa.show');
// Dieksekusi bila tidak ada route yang cocok (letakkan paling bawah)
Route::fallback(function () {
return response('Maaf, halaman yang Anda cari tidak tersedia.', 404);
});

Route::get('/products',[ProductController::class,'index']);


/*Route::get('/products/{id}',
function($id){
    return 'Produk #' . $id;
});*/
Route::get('/products/{id}',
[ProductController::class,'show']);
// Route untuk menampilkan daftar jurusan
Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');

// Route untuk menambah data jurusan (form dan proses simpan)
Route::get('/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
Route::post('/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');

// Route untuk menampilkan detail jurusan berdasarkan ID
Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
Route::get('/jurusan/create', [JurusanController::class, 'create'])->name('jurusan.create');
Route::post('/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');

Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])->name('jurusan.edit');
Route::put('/jurusan/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
Route::get('/jurusan/{id}', [JurusanController::class, 'show'])->name('jurusan.show');

Route::get('/matakuliah', [MatakuliahController::class, 'index'])->name('matakuliah.index');
Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])->name('matakuliah.create');
Route::post('/matakuliah', [MatakuliahController::class, 'store'])->name('matakuliah.store');
Route::get('/matakuliah/{matakuliah}', [MatakuliahController::class, 'show'])->name('matakuliah.show');

Route::get('/', fn () => redirect('/inner'));

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
});