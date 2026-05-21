<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('galeri.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/galeri')->name('dashboard');
    Route::get('/galeri', [PhotoController::class, 'index'])->name('galeri.index');
    Route::get('/pencarian', [PhotoController::class, 'search'])->name('pencarian.index');
    Route::get('/jelajahi', [PhotoController::class, 'explore'])->name('jelajahi.index');
    Route::get('/notifikasi', [PhotoController::class, 'notifications'])->name('notifikasi.index');
    Route::get('/profile', [PhotoController::class, 'profile'])->name('profile.index');
    Route::get('/pengaturan', [PhotoController::class, 'settings'])->name('pengaturan.index');
    Route::get('/foto/tambah', [PhotoController::class, 'create'])->name('foto.create');
    Route::get('/foto/{photo}', [PhotoController::class, 'show'])->name('foto.show');
    Route::post('/foto', [PhotoController::class, 'store'])->name('foto.store');
    Route::get('/foto/{photo}/edit', [PhotoController::class, 'edit'])->name('foto.edit');
    Route::put('/foto/{photo}', [PhotoController::class, 'update'])->name('foto.update');
    Route::delete('/foto/{photo}', [PhotoController::class, 'destroy'])->name('foto.destroy');
    Route::post('/foto/{photo}/like', [PhotoController::class, 'toggleLike'])->name('foto.like');
    Route::post('/foto/{photo}/simpan', [PhotoController::class, 'toggleSave'])->name('foto.save');
    Route::get('/foto/{photo}/komentar', [PhotoController::class, 'getComments'])->name('foto.comments.json');
    Route::post('/foto/{photo}/komentar', [PhotoController::class, 'storeComment'])->name('foto.comment');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
