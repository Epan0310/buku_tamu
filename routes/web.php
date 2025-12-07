<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HaloController;
use App\Http\Controllers\RegisterController;

// --- 1. JALUR UMUM (Bisa Diakses Siapa Saja) ---

// Halaman Utama langsung ke Buku Tamu
Route::get('/', [HaloController::class, 'sapa']);

// Halaman Buku Tamu
Route::get('/sapa', [HaloController::class, 'sapa'])->name('sapa.index');

// Kirim Pesan
Route::post('/kirim-sapa', [HaloController::class, 'terima_sapa'])->name('sapa.store');

// Login & Register
Route::get('/login', [HaloController::class, 'form_login'])->name('login');
Route::post('/login', [HaloController::class, 'proses_login']);

Route::get('/daftar', [RegisterController::class, 'form_daftar'])->name('daftar');
Route::post('/daftar', [RegisterController::class, 'proses_daftar']);


// --- 2. JALUR KHUSUS (Harus Login Dulu) ---
Route::middleware(['auth'])->group(function () {
    
    // Logout
    Route::post('/logout', [HaloController::class, 'logout'])->name('logout');

    // --- PERBAIKAN DISINI (Menyesuaikan URL sapa/edit) ---
    
    // Edit (Tampilan Form)
    Route::get('/sapa/edit/{id}', [HaloController::class, 'edit_pesan'])->name('pesan.edit');
    
    // Update (Proses Simpan Perubahan)
    Route::put('/sapa/update/{id}', [HaloController::class, 'update_pesan'])->name('pesan.update'); // Pakai PUT karena update

    // Hapus Pesan
    Route::delete('/sapa/hapus/{id}', [HaloController::class, 'hapus_pesan'])->name('pesan.hapus');

    Route::get('/dashboard', [HaloController::class, 'dashboard'])->name('dashboard');

    Route::get('/dashboard/pesan', [HaloController::class, 'kelola_pesan'])->name('dashboard.pesan');

    Route::get('/dashboard/users', [HaloController::class, 'kelola_user'])->name('dashboard.users');
    Route::put('/dashboard/users/{id}/role', [HaloController::class, 'ganti_role'])->name('user.role');
    Route::delete('/dashboard/users/{id}/hapus', [HaloController::class, 'hapus_user'])->name('user.hapus');

    Route::get('/dashboard/profil', [HaloController::class, 'edit_profil'])->name('dashboard.profil');
    Route::put('/dashboard/profil', [HaloController::class, 'update_profil'])->name('profil.update');

    Route::get('/dashboard/laporan-cetak', [HaloController::class, 'cetak_laporan'])->name('laporan.cetak');
});