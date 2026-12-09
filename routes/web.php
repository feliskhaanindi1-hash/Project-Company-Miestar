<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $profil = AdminController::getProfilData();
    return view('karyawan.home', compact('profil'));
})->name('home');

Route::get('/about', function () {
    $profil = AdminController::getProfilData();
    return view('karyawan.about', compact('profil'));
})->name('about');

Route::get('/services', function () {
    return view('karyawan.services');
})->name('services');

// Menggunakan MenuController
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');

// Route Login Admin (terbuka sebelum login)
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');

// Route Admin (terlindungi middleware admin.auth)
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('/laporan-pdf', [AdminController::class, 'laporanPdf'])->name('admin.laporan.pdf');

        Route::put('/profil', [AdminController::class, 'updateProfil'])->name('admin.profil.update');

        Route::post('/data-admin', [AdminController::class, 'storeAdmin'])->name('admin.data.store');
        Route::put('/data-admin/{id}', [AdminController::class, 'updateAdmin'])->name('admin.data.update');
        Route::delete('/data-admin/{id}', [AdminController::class, 'destroyAdmin'])->name('admin.data.destroy');

        Route::post('/karyawan', [AdminController::class, 'storeKaryawan'])->name('admin.karyawan.store');
        Route::put('/karyawan/{id}', [AdminController::class, 'updateKaryawan'])->name('admin.karyawan.update');
        Route::delete('/karyawan/{id}', [AdminController::class, 'destroyKaryawan'])->name('admin.karyawan.destroy');

        Route::post('/menu', [AdminController::class, 'storeMenu'])->name('admin.menu.store');
        Route::put('/menu/{id}', [AdminController::class, 'updateMenu'])->name('admin.menu.update');
        Route::delete('/menu/{id}', [AdminController::class, 'destroyMenu'])->name('admin.menu.destroy');

        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    });
});