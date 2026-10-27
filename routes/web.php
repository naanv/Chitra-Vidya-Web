<?php

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Route;

// Rute Publik (Akan dikembangkan penuh di Fase 2 - 4)
Route::get('/', function () {
    $siteName = SiteSetting::get('site_name', 'Chitra Vidya');
    $schoolName = SiteSetting::get('school_name', 'SMK Pariwisata Triatma Jaya Badung');
    $publisherName = SiteSetting::get('publisher_name', 'Ekstrakurikuler Jurnalistik dan OSIS TJ STAR');

    return view('welcome', compact('siteName', 'schoolName', 'publisherName'));
})->name('home');

// Rute Dashboard Pengelolaan (Dipisah ke routes/dashboard.php)
require __DIR__.'/dashboard.php';

// Rute Autentikasi
require __DIR__.'/auth.php';
