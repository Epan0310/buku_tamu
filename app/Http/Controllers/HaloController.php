<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\NotifTamuBaru;
use Illuminate\Http\Request;
use App\Models\Pesan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Wajib ada buat hapus file foto
use Illuminate\Support\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class HaloController extends Controller
{
    // --- FITUR UTAMA (PUBLIK) ---

    public function sapa(Request $request)
    {
        // 1. Ambil kata kunci pencarian (kalau ada)
        $keyword = $request->input('cari');

        // 2. Mulai query
        $query = Pesan::query();

        // 3. Filter data jika ada pencarian
        if ($keyword) {
            $query->where('nama', 'like', '%' . $keyword . '%')
                  ->orWhere('ucapan', 'like', '%' . $keyword . '%');
        }

        // 4. Ambil data (terbaru & dipaginasi 5 per halaman)
        $data_tamu = $query->latest()->paginate(5);
        
        // Agar pagination tetap membawa kata kunci pencarian
        $data_tamu->appends(['cari' => $keyword]);

        return view('sapaan', ['tamu' => $data_tamu]);
    }

    public function terima_sapa(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'nama_user' => 'required|min:3|max:50',
            'ucapan_user' => 'required|min:5',
            'foto_user' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // 2. Simpan Data
        $data_baru = new Pesan();
        $data_baru->nama = $request->input('nama_user');
        $data_baru->ucapan = $request->input('ucapan_user');

        // 3. Simpan Foto (Jika ada)
        if ($request->hasFile('foto_user')) {
            // Simpan ke folder: storage/app/public/fotos
            $path = $request->file('foto_user')->store('fotos', 'public');
            $data_baru->foto = $path;
        }

        $data_baru->save(); // <--- Data tersimpan di database

        // --- DEBUGGING EMAIL (TANPA TRY-CATCH) ---
        // Kalau settingan .env salah, aplikasi bakal ERROR MERAH di sini.
        // Baca pesan errornya baik-baik.
        
        \Illuminate\Support\Facades\Mail::to('admin@guestpro.com')->send(new \App\Mail\NotifTamuBaru($data_baru));

        // -----------------------------------------

        return redirect('/sapa')->with('sukses', 'Pesan berhasil dikirim!');
    }

    // --- FITUR ADMIN ---

    public function hapus_pesan($id_pesan)
    {
        // HAPUS atau KOMENTARI pengecekan admin disini
        // if (Auth::user()->role !== 'admin') { abort(403); }  <-- INI DIHAPUS

        $pesan = Pesan::find($id_pesan);
        if ($pesan->foto && Storage::disk('public')->exists($pesan->foto)) {
            Storage::disk('public')->delete($pesan->foto);
        }
        $pesan->delete();
        return redirect('/sapa')->with('sukses', 'Pesan berhasil dihapus!');
    }

    public function edit_pesan($id_pesan)
    {
        // HAPUS pengecekan admin disini juga biar Dami bisa masuk halaman edit
        
        $pesan = Pesan::find($id_pesan);
        return view('edit', ['data' => $pesan]);
    }

    // --- BAGIAN INI YANG DIMODIFIKASI UNTUK UPDATE FOTO ---
    public function update_pesan(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'nama_user'     => 'required|min:3|max:50',
            'ucapan_user'   => 'required|min:5',
            'foto_user'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'balasan_admin' => 'nullable|string'
        ]);

        $tamu = Pesan::find($id);
        
        // --- SEMUA USER (DAMI & EPAN) BOLEH UBAH INI ---
        $tamu->nama   = $request->input('nama_user');
        $tamu->ucapan = $request->input('ucapan_user');
        
        // Logic Foto (Semua user boleh ganti foto pesan)
        if ($request->hasFile('foto_user')) {
            if ($tamu->foto && Storage::disk('public')->exists($tamu->foto)) {
                Storage::disk('public')->delete($tamu->foto);
            }
            $tamu->foto = $request->file('foto_user')->store('fotos', 'public');
        }

        // --- SPESIAL: HANYA ADMIN YANG BOLEH UBAH BALASAN ---
        if (Auth::user()->role == 'admin') {
            // Kalau Epan yang login, simpan balasannya
            $tamu->balasan = $request->input('balasan_admin');
        }
        // Kalau Dami yang login, kode di atas dilewati (balasan tidak tersentuh/tetap null)
        // ----------------------------------------------------

        $tamu->save();

        return redirect('/sapa')->with('sukses', 'Data berhasil diupdate!');
    }
    // -------------------------------------------------------

    // --- FITUR LOGIN/LOGOUT ---

    public function form_login()
    {
        return view('login');
    }

    public function proses_login(Request $request)
    {
        // 1. Validasi input
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek Login
        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();

            // --- LOGIKA PENGARAHAN JALAN (REDIRECT) ---
            
            // Kalau dia Admin, lempar ke Dashboard
            if (Auth::user()->role == 'admin') {
                return redirect()->route('dashboard')->with('sukses', 'Selamat datang di Dashboard, Bos! 😎');
            }

            // Kalau User Biasa (Dami), lempar ke Halaman Depan aja
            return redirect()->route('sapa.index')->with('sukses', 'Berhasil Login! Silakan kirim pesan.');
        }

        // 3. Kalau gagal
        return back()->with('error', 'Email atau Password salah!');
    }
    
    // Function logout tetap sama, cuma hapus baris 'session forget'
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/sapa')->with('sukses', 'Berhasil Logout 👋');
    }

    public function dashboard()
    {
        // 1. Data Statistik Utama
        $total_pesan = Pesan::count();
        $pesan_hari_ini = Pesan::whereDate('created_at', date('Y-m-d'))->count();
        
        // 2. Data Pesan Terbaru (untuk tabel)
        $pesan_terbaru = Pesan::latest()->take(5)->get();

        // 3. DATA UNTUK GRAFIK (7 Hari Terakhir)
        // Kita buat array kosong untuk label (tanggal) dan data (jumlah)
        $labels = [];
        $data_grafik = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->format('Y-m-d'); // Contoh: 2023-10-25
            
            // Hitung jumlah pesan pada tanggal tersebut
            $jumlah = Pesan::whereDate('created_at', $tanggal)->count();
            
            // Masukkan ke array (Format label: "25 Oct")
            $labels[] = now()->subDays($i)->format('d M'); 
            $data_grafik[] = $jumlah;
        }

        return view('admin.dashboard', compact(
            'total_pesan', 
            'pesan_hari_ini', 
            'pesan_terbaru',
            'labels',       // Kirim label tanggal
            'data_grafik'   // Kirim data jumlah
        ));
    }

    public function kelola_pesan()
    {
        // 1. Cek Admin (Wajib)
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // 2. Ambil semua pesan (Paginasi 10 per halaman biar rapi)
        $semua_pesan = Pesan::latest()->paginate(10);

        // 3. Tampilkan ke view admin
        return view('admin.pesan', ['pesan' => $semua_pesan]);
    }

    public function kelola_user()
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $semua_user = \App\Models\User::latest()->paginate(10);
        return view('admin.users', ['users' => $semua_user]);
    }

    // 2. Fitur Angkat Jadi Admin / Turunkan Jadi User
    public function ganti_role($id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $user = \App\Models\User::find($id);

        // Jangan biarkan Admin menghapus/mengubah dirinya sendiri (biar gak terkunci)
        if ($user->id == Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa mengubah jabatanmu sendiri!');
        }

        // Logika Switch: Kalau admin jadi user, kalau user jadi admin
        if ($user->role == 'admin') {
            $user->role = 'user';
            $msg = 'Role berhasil diturunkan jadi User biasa.';
        } else {
            $user->role = 'admin';
            $msg = 'Selamat! User berhasil diangkat jadi Admin.';
        }
        
        $user->save();
        return back()->with('sukses', $msg);
    }

    // 3. Hapus User
    public function hapus_user($id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $user = \App\Models\User::find($id);

        if ($user->id == Auth::id()) {
            return back()->with('error', 'Dilarang menghapus akun sendiri!');
        }

        $user->delete();
        return back()->with('sukses', 'Akun user berhasil dihapus selamanya.');
    }

    public function edit_profil()
    {
        return view('admin.profile');
    }

    // 2. Simpan Perubahan Profil
    public function update_profil(Request $request)
    {
        // Validasi Input
        $request->validate([
            'name'  => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . Auth::id(), // Cek email unik (kecuali punya sendiri)
            'password_lama' => 'nullable|required_with:password_baru', // Wajib diisi kalau mau ganti password
            'password_baru' => 'nullable|min:6|confirmed', // Harus ada konfirmasi (password_baru_confirmation)
        ]);

        $user = \App\Models\User::find(Auth::id());

        // A. Update Data Diri
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        // B. Update Password (Hanya jika diisi)
        if ($request->filled('password_lama')) {
            // Cek: Apakah password lama benar?
            if (!\Illuminate\Support\Facades\Hash::check($request->password_lama, $user->password)) {
                return back()->with('error', 'Password lama salah! Gagal mengganti password.');
            }

            // Kalau benar, simpan password baru (dienkripsi)
            $user->password = bcrypt($request->password_baru);
        }

        $user->save();
        return back()->with('sukses', 'Profil berhasil diperbarui!');
    }

    public function cetak_laporan()
    {
        // 1. Cek Admin
        if (Auth::user()->role !== 'admin') { abort(403); }

        // 2. Ambil SEMUA data pesan (Urutkan dari yang terbaru)
        $semua_pesan = Pesan::latest()->get();

        // 3. Tampilkan view khusus cetak
        return view('admin.cetak', ['pesan' => $semua_pesan]);
    }

    public function lihat_qrcode()
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        // Kita arahkan QR ke halaman Buku Tamu
        // Kalau masih di laptop, isinya localhost. Kalau sudah hosting, otomatis jadi domain kamu.
        $url_tamu = url('/'); 

        return view('admin.qrcode', ['url' => $url_tamu]);
    }
}