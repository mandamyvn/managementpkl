<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TempatPklController;
use App\Http\Controllers\PenempatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\UserController;

// Halaman awal
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Middleware test
Route::get('/test-middleware', function () {
    return "Ini adalah halaman setelah middleware";
})->middleware('test');

// ✅ Route untuk user login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Route untuk ADMIN
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('tempat-pkl', TempatPklController::class)->except(['show']);
    Route::resource('penempatan', PenempatanController::class);
    Route::resource('laporan', LaporanController::class);
    Route::resource('penilaian', PenilaianController::class);
});

// ✅ Route untuk GURU
Route::middleware(['auth', 'guru'])->group(function () {
    // Melihat data siswa
    Route::get('/guru/siswa', [SiswaController::class, 'index'])->name('guru.siswa.index');

    // Melihat tempat PKL
    Route::get('/guru/tempat-pkl', [TempatPklController::class, 'index'])->name('guru.tempat-pkl.index');

    // Penempatan: hanya edit dan update
    Route::get('/guru/penempatan', [PenempatanController::class, 'index'])->name('guru.penempatan.index');
    Route::get('/guru/penempatan/{id}/edit', [PenempatanController::class, 'edit'])->name('guru.penempatan.edit');
    Route::put('/guru/penempatan/{id}/update', [PenempatanController::class, 'update'])->name('guru.penempatan.update');

    // Laporan: lihat
    Route::get('/guru/laporan', [LaporanController::class, 'index'])->name('guru.laporan.index');

    // Penilaian: lihat & edit
    Route::get('guru/penilaian/index', [PenilaianController::class, 'index'])->name('guru.penilaian.index');
    Route::get('guru/penilaian/create', [PenilaianController::class, 'create'])->name('guru.penilaian.create');
    Route::post('guru/penilaian', [PenilaianController::class, 'store'])->name('guru.penilaian.store');
    Route::get('guru/penilaian/{penilaian}/edit', [PenilaianController::class, 'edit'])->name('guru.penilaian.edit');
    Route::put('guru/penilaian/{penilaian}', [PenilaianController::class, 'update'])->name('guru.penilaian.update');
});

// ✅ Route untuk SISWA
Route::middleware(['auth', 'siswa'])->group(function () {
    Route::get('/siswa/tempat-pkl/index', [TempatPklController::class, 'index'])->name('siswa.tempat-pkl.index');
    Route::get('/siswa/penempatan/index', [PenempatanController::class, 'index'])->name('siswa.penempatan.index');
    
    Route::get('/siswa/laporan/index', [LaporanController::class, 'index'])->name('siswa.laporan.index');
    Route::get('/siswa/laporan/create', [LaporanController::class, 'create'])->name('siswa.laporan.create');
    Route::post('/siswa/laporan/store', [LaporanController::class, 'store'])->name('siswa.laporan.store');

    Route::get('/siswa/penilaian/index', [PenilaianController::class, 'index'])->name('siswa.penilaian.index');
});

require __DIR__.'/auth.php';
