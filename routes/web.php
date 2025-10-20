<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Site\SiteController;

Route::get('/cek-koneksi', [SiteController::class, 'cekKoneksi'])->name('Site.cek-koneksi');
Route::get('/home', [SiteController::class, 'home']);
Route::get('/struktur-org', [SiteController::class, 'struktur']);
Route::get('/layanan', [SiteController::class, 'layanan']);
Route::get('/visi-misi', [SiteController::class, 'visiMisi']);


use App\Http\Controllers\Admin\JenisHewanController;
Route::get('admin/jenis-hewan', [JenisHewanController::class, 'index'])->name('admin.jenis-hewan.index');

use App\Http\Controllers\Admin\RasHewanController;
Route::get('admin/ras-hewan', [RasHewanController::class, 'index'])->name('admin.ras-hewan.index');

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });
});

use App\Http\Controllers\Admin\DashboardController;

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});
