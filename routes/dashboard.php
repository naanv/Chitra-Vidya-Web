<?php

use App\Http\Controllers\Dashboard\ArticleController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\MediaController;
use App\Http\Controllers\Dashboard\ReviewQueueController;
use App\Http\Controllers\Dashboard\StyleguideController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/styleguide', [StyleguideController::class, 'index'])->name('styleguide');

    // Manajemen Berita
    Route::resource('articles', ArticleController::class);
    Route::post('/articles/{article}/retract', [ArticleController::class, 'retract'])->name('articles.retract');

    // Endpoint Upload Media untuk Tiptap Editor
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');

    // Antrean Review (Editor & Admin)
    Route::prefix('review')->name('review.')->group(function () {
        Route::get('/', [ReviewQueueController::class, 'index'])->name('index');
        Route::get('/articles/{article}', [ReviewQueueController::class, 'showArticle'])->name('article');
        Route::post('/articles/{article}', [ReviewQueueController::class, 'reviewArticle'])->name('article.submit');
    });

    // Manajemen Kategori (Editor & Admin)
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
});
