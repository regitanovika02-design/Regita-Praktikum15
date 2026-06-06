<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TagController; 
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE UMUM (Bisa Diakses Siapa Saja)
// ==========================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('user.beranda');
});

Route::get('/tentang', function () {
    return view('user.tentang');
});

/**
 * TUGAS PRAKTIKUM: Detail Berita Publik (Show Page)
 * Diarahkan ke ArticleController pada method show
 */
// Rute publik untuk melihat detail berita berdasarkan slug
Route::get('/berita/{slug}', [ArticleController::class, 'show'])
->name('berita.show');

// ==========================================
// RUTE DASHBOARD BAWAAN BREEZE
// ==========================================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// RUTE GROUP BACKEND ADMIN (Perintah Dosen + Breeze Layout)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Halaman Utama Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD Utama (Pengguna, Kategori, Berita & Tag)
    Route::resource('admin/users', UserController::class)->names('users');
    Route::resource('admin/categories', CategoryController::class)->names('categories');
    Route::resource('admin/articles', ArticleController::class)->names('articles');
    Route::resource('admin/tags', TagController::class)->names('tags');

    // ==========================================
    // SINKRONISASI MENU SB ADMIN 2 (COMPONENTS, UTILITIES, CHARTS, TABLES)
    // ==========================================
    
    // 1. Menu Charts: Menampilkan halaman grafik statistik berita & kategori
    Route::get('/admin/charts', function () {
        return view('admin.charts');
    })->name('admin.charts');

    // 2. Menu Tables: Menampilkan master data log tabel sistem
    Route::get('/admin/tables', function () {
        return view('admin.tables');
    })->name('admin.tables');

});


// ==========================================
// RUTE MANAGEMENT PROFILE (Bawaan Breeze)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Sistem Autentikasi bawaan Breeze (WAJIB ADA)
require __DIR__.'/auth.php';