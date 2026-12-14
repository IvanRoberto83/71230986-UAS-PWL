<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
    Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
    Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');

    Route::get('/transaksi/create', [TransaksiPeminjamanController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiPeminjamanController::class, 'store'])->name('transaksi.store');
    Route::delete('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'destroy'])->name('transaksi.destroy');
});

// User: cetak PDF, melihat daftar tugas, dan memperbarui tugas
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/peralatan/pdf', [PeralatanController::class, 'pdf'])->name('peralatan.pdf');
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');
    Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])->name('peralatan.edit');

    Route::get('/transaksi/pdf', [TransaksiPeminjamanController::class, 'pdf'])->name('transaksi.pdf');
    Route::get('/transaksi', [TransaksiPeminjamanController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}/edit', [TransaksiPeminjamanController::class, 'edit'])->name('transaksi.edit');
    Route::put('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'update'])->name('transaksi.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
