<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes - Perpustakaan Digital
|--------------------------------------------------------------------------
*/

// --- GUEST ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth', 'prevent-back'])->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- GROUP ADMIN & PETUGAS ---
    Route::prefix('admin')->group(function () {
        
        // Dashboard (Pindah logika ke controller/view biar ga Error Closure)
        Route::get('/dashboard', function () {
            if (Auth::user()->role === 'peminjam') {
                return redirect()->route('peminjam.dashboard');
            }
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // CRUD Buku & Kategori
        Route::controller(BukuController::class)->group(function () {
            Route::get('/buku', 'index')->name('buku.index'); 
            Route::post('/buku/store', 'store')->name('buku.store');
            Route::put('/buku/{id}', 'update')->name('buku.update'); 
            Route::delete('/buku/{id}', 'destroy')->name('buku.destroy');
            Route::post('/kategori/store', 'storeKategori')->name('kategori.store');
        });

        // Fitur Laporan
        Route::controller(LaporanController::class)->group(function () {
            Route::get('/laporan', 'index')->name('laporan.index');
            Route::get('/laporan/cetak', 'cetak')->name('laporan.cetak');
            Route::put('/laporan/update/{id}', 'updateStatus')->name('peminjaman.update');
        });

        // Manajemen User
        Route::controller(AuthController::class)->group(function () {
            Route::get('/users', 'indexUser')->name('admin.users.index');
            Route::get('/users/create', 'showRegisterPetugas')->name('admin.users.create');
            Route::post('/users/store', 'storePetugas')->name('admin.users.store');
            Route::delete('/users/{id}', 'destroyUser')->name('admin.users.destroy');
        });
    });

    // --- GROUP PEMINJAM ---
    Route::prefix('peminjam')->group(function () {
        Route::get('/dashboard', [BukuController::class, 'daftarBukuPeminjam'])->name('peminjam.dashboard');
        Route::get('/koleksi', [LaporanController::class, 'index'])->name('peminjam.koleksi');
        Route::get('/riwayat', [LaporanController::class, 'index'])->name('peminjam.laporan');
        Route::post('/pinjam', [BukuController::class, 'pinjamBuku'])->name('peminjam.store_pinjam');
        
        Route::get('/ulasan/{id}', function ($id) {
            return view('peminjam.ulasan', compact('id')); 
        })->name('peminjam.ulasan');
    });
});