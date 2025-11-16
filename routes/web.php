<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $photos = \App\Models\Photo::with('category')->latest()->take(12)->get();
    return view('welcome', compact('photos'));
});

Route::get('/galeri', function () {
    $photos = \App\Models\Photo::with('category')->latest()->get();
    return view('galeri', compact('photos'));
})->name('galeri');

Route::get('/informasi', [\App\Http\Controllers\NewsController::class, 'index'])->name('informasi');
Route::get('/tentang', fn() => view('tentang'));
Route::get('/kontak', fn() => view('kontak'));

// Auth
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Admin (protected)
Route::middleware('auth')->prefix('admin')->group(function() {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/galeri', [\App\Http\Controllers\Admin\GalleryController::class, 'index'])->name('admin.gallery.index');
    Route::get('/galeri/create', [\App\Http\Controllers\Admin\GalleryController::class, 'create'])->name('admin.gallery.create');
    Route::post('/galeri', [\App\Http\Controllers\Admin\GalleryController::class, 'store'])->name('admin.gallery.store');
    Route::get('/galeri/{photo}/edit', [\App\Http\Controllers\Admin\GalleryController::class, 'edit'])->name('admin.gallery.edit');
    Route::put('/galeri/{photo}', [\App\Http\Controllers\Admin\GalleryController::class, 'update'])->name('admin.gallery.update');
    Route::delete('/galeri/{photo}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroy'])->name('admin.gallery.destroy');

    Route::get('/kategori', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.category.index');
    Route::post('/kategori', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('admin.category.store');
    Route::put('/kategori/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('admin.category.update');
    Route::delete('/kategori/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.category.destroy');

    Route::get('/berita', [\App\Http\Controllers\Admin\NewsController::class, 'index'])->name('admin.news.index');
    Route::get('/berita/create', [\App\Http\Controllers\Admin\NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/berita', [\App\Http\Controllers\Admin\NewsController::class, 'store'])->name('admin.news.store');
    Route::get('/berita/{news}/edit', [\App\Http\Controllers\Admin\NewsController::class, 'edit'])->name('admin.news.edit');
    Route::put('/berita/{news}', [\App\Http\Controllers\Admin\NewsController::class, 'update'])->name('admin.news.update');
    Route::delete('/berita/{news}', [\App\Http\Controllers\Admin\NewsController::class, 'destroy'])->name('admin.news.destroy');
});
