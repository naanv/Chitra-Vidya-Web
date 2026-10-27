<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MagazineController;
use Illuminate\Support\Facades\Route;

// Rute Publik Berita & Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Rute Publik Majalah & Flipbook
Route::get('/majalah', [MagazineController::class, 'index'])->name('magazines.index');
Route::get('/majalah/{slug}', [MagazineController::class, 'show'])->name('magazines.show');
Route::get('/majalah/{slug}/file', [MagazineController::class, 'download'])->name('magazines.download');

// Rute Publik Tentang Kami (Profil Organisasi & Kepengurusan)
Route::get('/tentang', [AboutController::class, 'index'])->name('about');

// Alias route('dashboard')
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// Profil Akun
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rute Dashboard Pengelolaan (Dipisah ke routes/dashboard.php)
Route::prefix('dashboard')->name('dashboard.')->group(base_path('routes/dashboard.php'));

// Rute Autentikasi
require __DIR__.'/auth.php';
