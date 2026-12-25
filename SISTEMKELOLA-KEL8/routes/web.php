<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;

// Beranda: user login ke dashboard, tamu ke daftar event
Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('events.index'))->name('home');

// ===== PUBLIK: tamu boleh melihat =====
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/speakers', [SpeakerController::class, 'index'])->name('speakers.index');
Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');

// ===== HANYA TAMU =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ===== WAJIB LOGIN =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('peserta', PesertaController::class)
            ->parameters(['peserta' => 'peserta'])
            ->except(['index', 'create', 'store', 'show']);

        Route::resource('events', EventController::class)->except(['index', 'show']);

        Route::resource('speakers', SpeakerController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::get('/tiket/create', [TiketController::class, 'create'])->name('tiket.create');
        Route::post('/tiket/store', [TiketController::class, 'store'])->name('tiket.store');
        Route::get('/tiket/{id}/edit', [TiketController::class, 'edit'])->name('tiket.edit');
        Route::put('/tiket/{id}', [TiketController::class, 'update'])->name('tiket.update');
        Route::delete('/tiket/{id}', [TiketController::class, 'destroy'])->name('tiket.destroy');

        Route::get('/admin/tambah', [AuthController::class, 'showCreateAdmin'])->name('admin.create');
        Route::post('/admin/store', [AuthController::class, 'storeAdmin'])->name('admin.store');
        Route::get('/admin/laporan', [TiketController::class, 'laporanPenjualan'])->name('admin.laporan');
    });

    // Admin dan user: biodata peserta + beli tiket
    Route::resource('peserta', PesertaController::class)->only(['index', 'create', 'store']);

    // User: kelola biodata milik sendiri
    Route::get('/biodata/edit', [PesertaController::class, 'editSaya'])->name('peserta.edit_saya');
    Route::put('/biodata', [PesertaController::class, 'updateSaya'])->name('peserta.update_saya');
    Route::delete('/biodata', [PesertaController::class, 'hapusSaya'])->name('peserta.hapus_saya');

    Route::get('/tiket/beli/{id}', [TiketController::class, 'formBeli'])->name('tiket.form_beli');
    Route::post('/tiket/beli/{id}', [TiketController::class, 'beli'])->name('tiket.beli');
    Route::get('/tiket-saya', [TiketController::class, 'tiketSaya'])->name('tiket.saya');
    Route::delete('/tiket/batal/{id}', [TiketController::class, 'batalkan'])->name('tiket.batal');
});

// Detail event publik (diletakkan setelah /events/create & dibatasi angka)
Route::get('/events/{event}', [EventController::class, 'show'])
    ->whereNumber('event')
    ->name('events.show');

// Endpoint JSON untuk TP Modul 5
Route::get('/api/events', function () {
    return \App\Models\Event::all();
});

