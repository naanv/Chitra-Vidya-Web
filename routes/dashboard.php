<?php

use App\Http\Controllers\Dashboard\AcademicPeriodController;
use App\Http\Controllers\Dashboard\ArticleController;
use App\Http\Controllers\Dashboard\AuditLogController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\MagazineController;
use App\Http\Controllers\Dashboard\MediaController;
use App\Http\Controllers\Dashboard\MemberController;
use App\Http\Controllers\Dashboard\MemberUnitController;
use App\Http\Controllers\Dashboard\PublisherController;
use App\Http\Controllers\Dashboard\ReviewQueueController;
use App\Http\Controllers\Dashboard\SiteSettingController;
use App\Http\Controllers\Dashboard\StyleguideController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'two-factor'])->group(function () {
    Route::get('/styleguide', [StyleguideController::class, 'index'])->name('styleguide');

    // Manajemen Berita
    Route::resource('articles', ArticleController::class);
    Route::post('/articles/{article}/retract', [ArticleController::class, 'retract'])->name('articles.retract');

    // Manajemen Majalah
    Route::resource('magazines', MagazineController::class);
    Route::post('/magazines/{magazine}/retract', [MagazineController::class, 'retract'])->name('magazines.retract');
    Route::post('/magazines/{magazine}/reprocess', [MagazineController::class, 'reprocess'])->name('magazines.reprocess');
    Route::get('/magazines/{magazine}/page/{page}', [MagazineController::class, 'previewPage'])->name('magazines.preview-page');

    // Endpoint Upload Media untuk Tiptap Editor
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');

    // Antrean Review (Editor & Admin)
    Route::prefix('review')->name('review.')->group(function () {
        Route::get('/', [ReviewQueueController::class, 'index'])->name('index');
        Route::get('/articles/{article}', [ReviewQueueController::class, 'showArticle'])->name('article');
        Route::post('/articles/{article}', [ReviewQueueController::class, 'reviewArticle'])->name('article.submit');
        Route::post('/articles/{article}/transfer', [ReviewQueueController::class, 'transferArticle'])->name('article.transfer');
        Route::get('/magazines/{magazine}', [ReviewQueueController::class, 'showMagazine'])->name('magazine');
        Route::post('/magazines/{magazine}', [ReviewQueueController::class, 'reviewMagazine'])->name('magazine.submit');
        Route::post('/magazines/{magazine}/transfer', [ReviewQueueController::class, 'transferMagazine'])->name('magazine.transfer');
    });

    // Manajemen Kategori (Editor & Admin)
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // Manajemen Struktur Tentang & Kepengurusan (Admin)
    Route::resource('members', MemberController::class)->except(['show']);
    Route::resource('periods', AcademicPeriodController::class)->except(['create', 'show', 'edit', 'destroy']);
    Route::post('/periods/copy-members', [AcademicPeriodController::class, 'copyMembers'])->name('periods.copy-members');
    Route::resource('units', MemberUnitController::class)->except(['create', 'show', 'edit', 'destroy']);

    // Manajemen Penerbit & Penugasan Editor (Admin)
    Route::resource('publishers', PublisherController::class)->only(['index', 'update']);

    // Manajemen Pengguna (Admin)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.update-role');
    Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Manajemen Penerbit & Penugasan Editor (Admin)
    Route::get('/publishers', [PublisherController::class, 'index'])->name('publishers.index');
    Route::put('/publishers/{publisher}', [PublisherController::class, 'update'])->name('publishers.update');

    // Pengaturan Situs (Admin)
    Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');

    // Audit Log Viewer (Admin)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
