<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\kritikController;
use App\Http\Controllers\tentangController;
use App\Http\Controllers\cariController;
use App\Http\Controllers\absensiController;
use App\Http\Controllers\HistoryController;
use App\Models\history;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::resource('kategori', KategoriController::class);
Route::resource('penerbit', PenerbitController::class);
Route::resource('buku', BukuController::class);
Route::resource('kritik', kritikController::class);
Route::resource('tentang', tentangController::class);
Route::resource('cari', cariController::class);
Route::resource('absensi', absensiController::class);
Route::resource('history', historyController::class);

Route::get('/auth/login', [LoginController::class, 'index'])->name('login');
Route::post('/proses-daftar', [LoginController::class, 'register']);
Route::post('/proses-login', [LoginController::class, 'login']);

Route::get('/dashboard', function() {
    return "Selamat datang " . Auth::user()->nama;
})->middleware('auth');

// Tambahkan ini di routes/web.php
Route::get('/rlogin', [LoginController::class, 'showRegisterForm'])->name('register.page');

// Route untuk memproses login
Route::post('/proses-login', [LoginController::class, 'login']);

// Route untuk halaman buku (Pastikan ini ada!)
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/cari', [App\Http\Controllers\CariController::class, 'index'])->name('cari.index');

Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');

Route::post('/history/store', [HistoryController::class, 'store'])->name('history.store');