<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Kita panggil Model User bawaan Laravel
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // 1. Tampilkan Form Daftar
    public function form_daftar()
    {
        return view('daftar');
    }

    // 2. Proses Pendaftaran
    public function proses_daftar(Request $request)
    {
        // Validasi data
        $request->validate([
            'nama' => 'required|min:3|max:50',
            'email' => 'required|email|unique:users,email', // Email gak boleh kembar
            'password' => 'required|min:6|confirmed' // Confirmed artinya harus ada input ulang password
        ], [
            'email.unique' => 'Email ini sudah terdaftar, bos!',
            'password.confirmed' => 'Password konfirmasi tidak cocok.'
        ]);

        // Simpan ke Database User
        // User adalah tabel bawaan Laravel, kita tinggal pakai
        User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password wajib di-enkripsi (acak)
            // Kita anggap yang daftar lewat sini bukan admin
            // (Nanti kita atur logic adminnya terpisah)
        ]);

        return redirect('/login')->with('sukses', 'Akun berhasil dibuat! Silakan login.');
    }
}