<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ClaimReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/barang', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/barang/{item}', [CatalogController::class, 'show'])->name('catalog.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/mahasiswa', [DashboardController::class, 'mahasiswa'])
        ->middleware('role:mahasiswa')->name('mahasiswa.dashboard');

    Route::get('/petugas', [DashboardController::class, 'petugas'])
        ->middleware('role:petugas')->name('petugas.dashboard');

    Route::get('/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')->name('admin.dashboard');

    Route::middleware('role:mahasiswa,petugas')->group(function () {
        Route::get('/laporan', [ItemController::class, 'index'])->name('items.index');
        Route::get('/laporan/buat/{jenis}', [ItemController::class, 'create'])
            ->whereIn('jenis', ['hilang', 'ditemukan'])
            ->name('items.create');
        Route::post('/laporan', [ItemController::class, 'store'])->name('items.store');
        Route::get('/laporan/{item}/ubah', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/laporan/{item}', [ItemController::class, 'update'])->name('items.update');
    });

    Route::delete('/laporan/{item}', [ItemController::class, 'destroy'])
        ->middleware('role:mahasiswa,petugas,admin')
        ->name('items.destroy');

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/klaim-saya', [ClaimController::class, 'index'])->name('claims.index');
        Route::get('/barang/{item}/klaim', [ClaimController::class, 'create'])->name('claims.create');
        Route::post('/barang/{item}/klaim', [ClaimController::class, 'store'])->name('claims.store');
    });

    Route::middleware('role:petugas')->group(function () {
        Route::get('/verifikasi', [ClaimReviewController::class, 'index'])->name('review.index');
        Route::get('/verifikasi/{claim}', [ClaimReviewController::class, 'show'])->name('review.show');
        Route::post('/verifikasi/{claim}', [ClaimReviewController::class, 'decide'])->name('review.decide');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::post('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::resource('categories', CategoryController::class)->except(['show', 'create']);
    });
});