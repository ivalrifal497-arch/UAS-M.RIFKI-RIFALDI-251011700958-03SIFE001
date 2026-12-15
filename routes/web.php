<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelatihanController;
use Illuminate\Support\Facades\Route;

// ===== Publik (tanpa login) =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::view('/cara-ikut', 'cara')->name('cara');
Route::view('/faq', 'faq')->name('faq');
Route::get('/jadwal', [HomeController::class, 'jadwal'])->name('jadwal');
Route::get('/pelatihan', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/pelatihan/{id}', [HomeController::class, 'detail'])->name('katalog.detail')->whereNumber('id');

// Jaring pengaman kalau URL sempat berbelok ke /%251
Route::get('/%251', fn () => redirect()->route('katalog'));
Route::get('/{any}', fn () => redirect()->route('katalog'))->where('any', '.*%251.*');

// ===== Auth =====
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.process')->middleware('guest');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== Backend (wajib login) =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('pelatihan/export-pdf', [PelatihanController::class, 'exportPdf'])->name('pelatihan.pdf');
    Route::resource('pelatihan', PelatihanController::class);
});