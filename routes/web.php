<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PotensiController;
use App\Http\Controllers\BeritaController;
use App\Models\Berita;

// 1. Beranda (Diperbarui untuk memanggil berita terbaru)
Route::get('/', function () { 
    // Ambil 3 berita terbaru berdasarkan tanggal pembuatan
    $beritaTerbaru = Berita::latest()->take(3)->get();
    
    // Kirim data ke view
    return view('pages.home', compact('beritaTerbaru')); 
})->name('home');

// 2. Profil, Struktur Pemerintahan, & Data Desa
Route::get('/profil', function () { return view('pages.profil'); })->name('profil');
Route::get('/profil/struktur-pemerintahan', function () { return view('pages.struktur-pemerintahan'); })->name('profil.struktur-pemerintahan');
Route::get('/profil/wilayah-geografis', function () { return view('pages.wilayah-geografis'); })->name('profil.wilayah-geografis');
Route::get('/data-desa', function () { return view('pages.data-desa'); })->name('data-desa');

// 3. Potensi
Route::get('/potensi', [PotensiController::class, 'index'])->name('potensi.index');
Route::get('/potensi/{slug}', [PotensiController::class, 'show'])->name('potensi.show');

// 4. Berita, Transparansi, Kontak
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/transparansi', function () { return view('pages.transparansi'); })->name('transparansi');
Route::get('/kontak', function () { return view('pages.kontak'); })->name('kontak');

/* --------------------------------------------------------------------------
   Web Routes - Autentikasi & Panel Admin
-------------------------------------------------------------------------- */
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Area Admin CRUD Lengkap
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
    
    // CRUD Berita Admin
    Route::get('/berita', [App\Http\Controllers\Admin\AdminBeritaController::class, 'index'])->name('admin.berita.index');
    Route::get('/berita/create', [App\Http\Controllers\Admin\AdminBeritaController::class, 'create'])->name('admin.berita.create');
    Route::post('/berita', [App\Http\Controllers\Admin\AdminBeritaController::class, 'store'])->name('admin.berita.store');
    Route::get('/berita/{id}/edit', [App\Http\Controllers\Admin\AdminBeritaController::class, 'edit'])->name('admin.berita.edit');
    Route::put('/berita/{id}', [App\Http\Controllers\Admin\AdminBeritaController::class, 'update'])->name('admin.berita.update');
    Route::delete('/berita/{id}', [App\Http\Controllers\Admin\AdminBeritaController::class, 'destroy'])->name('admin.berita.destroy');
});

Route::fallback(function () { return response()->view('errors.404', [], 404); });