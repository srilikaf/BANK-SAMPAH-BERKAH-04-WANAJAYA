<?php

use App\Http\Controllers\SampahController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return redirect('/admin/login');
// });

Route::get('/', function () {
    return view('welcome');
});

Route::get('/welcome', function () {
    return view('welcome');
});
use App\Http\Controllers\PDFController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Admin\PesanKontakController;

// Route untuk halaman berita
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
// Route untuk halaman kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');
// Untuk handle form submit
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');
// Route untuk halaman Pdf
Route::get('/transaksi-penarikan/pdf', [PDFController::class, 'generatePDF'])->name('transaksi-penarikan.pdf');
Route::get('/transaksi-penarikan/{id}/pdf', [PDFController::class, 'generatePDF'])->name('transaksi-penarikan.pdf');
Route::get('/transaksi-setor/{id}/pdf', [PDFController::class, 'generateTransaksiSetorPDF'])->name('transaksi-setor.pdf');
// routes/web.php
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/pesan', [PesanKontakController::class, 'index'])->name('admin.pesan');
});
// Route untuk halaman tentang kami
Route::get('/tentangkami', function () {
    return view('tentangkami');
})->name('tentangkami');
// Route untuk halaman data sampah
Route::get('/datasampah', [SampahController::class, 'indexsampah'])->name('datasampah');
// Route untuk halaman setor
Route::get('/setor', function () {
    return view('setor');
});
// Route untuk halaman daftar
Route::get('/daftar', function () {
    return view('daftar');
});
// Route untuk halaman daftar
Route::get('/sudah', function () {
    return view('sudah');
});