<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HaloController;
use App\Http\Controllers\RegisterController;

// --- 1. JALUR UMUM (Bisa Diakses Siapa Saja) ---

// Halaman Depan (Landing Page)
Route::get('/', function () {
    return view('landing');
});

// Halaman Buku Tamu (Lihat & Cari)
Route::get('/sapa', [HaloController::class, 'sapa'])->name('sapa.index');

// Kirim Pesan (POST)
Route::post('/kirim-sapa', [HaloController::class, 'terima_sapa'])->name('sapa.store');


// --- 2. AUTHENTICATION (Login, Register, Logout) ---

// Login
Route::get('/login', [HaloController::class, 'form_login'])->name('login');
Route::post('/login', [HaloController::class, 'proses_login']);

// Register
Route::get('/daftar', [RegisterController::class, 'form_daftar'])->name('daftar');
Route::post('/daftar', [RegisterController::class, 'proses_daftar']);

// Logout (Wajib dikasih name 'logout' biar tidak error)
Route::post('/logout', [HaloController::class, 'logout'])->name('logout');


// --- 3. JALUR KHUSUS ADMIN (Dashboard & Kelola Data) ---
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [HaloController::class, 'dashboard'])->name('dashboard');

    // Manajemen Pesan (Admin)
    Route::get('/dashboard/pesan', [HaloController::class, 'kelola_pesan'])->name('dashboard.pesan');
    
    // Manajemen User (Admin)
    Route::get('/dashboard/users', [HaloController::class, 'kelola_user'])->name('dashboard.users');
    Route::put('/dashboard/users/{id}/role', [HaloController::class, 'ganti_role'])->name('user.role');
    Route::delete('/dashboard/users/{id}/hapus', [HaloController::class, 'hapus_user'])->name('user.hapus');

    // Pengaturan Profil
    Route::get('/dashboard/profil', [HaloController::class, 'edit_profil'])->name('dashboard.profil');
    Route::put('/dashboard/profil', [HaloController::class, 'update_profil'])->name('profil.update');

    // Cetak Laporan
    Route::get('/dashboard/laporan-cetak', [HaloController::class, 'cetak_laporan'])->name('laporan.cetak');

    // Edit & Hapus Pesan (Action dari Dashboard/Halaman Depan)
    Route::get('/sapa/edit/{id}', [HaloController::class, 'edit_pesan'])->name('pesan.edit');
    Route::put('/sapa/update/{id}', [HaloController::class, 'update_pesan'])->name('pesan.update');
    Route::delete('/sapa/hapus/{id}', [HaloController::class, 'hapus_pesan'])->name('pesan.hapus');


    Route::get('/dashboard/qrcode', [HaloController::class, 'lihat_qrcode'])->name('dashboard.qrcode');
});