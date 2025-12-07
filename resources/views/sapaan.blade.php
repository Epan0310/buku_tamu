<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guestbook Estetik</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* --- 1. SETUP DASAR & ANIMASI BACKGROUND --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        a { text-decoration: none !important; }
        
        body {
            background: linear-gradient(45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #333;
        }

        @keyframes gradientBG { 
            0% { background-position: 0% 50%; } 
            50% { background-position: 100% 50%; } 
            100% { background-position: 0% 50%; } 
        }

        /* --- 2. GLASSMORPHISM CONTAINER (EFEK KACA) --- */
        .glass-container {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            width: 100%;
            max-width: 600px;
            padding: 30px;
            position: relative;
            z-index: 1;
        }

        h1, h2 { color: #fff; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); margin-bottom: 20px; text-align: center; }

        /* --- 3. INPUT FORM STYLING --- */
        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.6);
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            background: rgba(255, 255, 255, 0.9);
            transform: scale(1.02);
            box-shadow: 0 0 10px rgba(255,255,255,0.5);
        }

        input[type="file"] { padding: 8px; font-size: 0.9em; }
        label { color: #fff; font-size: 0.9em; margin-left: 5px; text-shadow: 0 1px 1px rgba(0,0,0,0.2); }

        /* --- 4. TOMBOL --- */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary { background: #333; color: white; width: 100%; margin-top: 10px; }
        .btn-primary:hover { background: #000; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

        /* --- 5. PESAN ERROR & VALIDASI --- */
        .error-msg {
            color: #ff4757; 
            font-size: 0.85em;
            margin-top: -8px;
            margin-bottom: 10px;
            display: block;
            font-weight: bold;
            padding-left: 5px;
            text-shadow: 0 1px 1px rgba(255,255,255,0.8);
        }

        /* --- 6. LIST TAMU CARD --- */
        .tamu-card {
            background: rgba(255, 255, 255, 0.4);
            margin-top: 15px;
            padding: 15px;
            border-radius: 15px;
            border-left: 5px solid #fff;
            position: relative;
            transition: transform 0.2s;
        }
        .tamu-card:hover { transform: translateX(5px); }

        .tamu-nama { font-weight: bold; color: #222; font-size: 1.1em; }
        .tamu-ucapan { color: #444; margin: 5px 0; font-style: italic; }
        .tamu-waktu { font-size: 0.7em; color: #666; display: flex; align-items: center; gap: 5px;}
        
        .tamu-foto {
            width: 100%;
            max-width: 200px;
            border-radius: 10px;
            margin-bottom: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: block;
        }

        /* --- 7. TOMBOL AKSI (EDIT/HAPUS) --- */
        .actions { float: right; margin-top: -5px; }
        .action-btn { font-size: 0.8em; padding: 5px 10px; margin-left: 5px; color: #fff; }
        .btn-edit { background: #f39c12; }
        .btn-hapus { background: #e74c3c; }

        .pagination {
            display: flex;
            justify-content: center;
            list-style: none; /* Hilangkan titik bullet */
            padding: 0;
            gap: 5px; /* Jarak antar tombol */
            margin-top: 20px;
        }

        .page-item .page-link {
            display: block;
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.5); /* Efek kaca */
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            font-size: 0.9em;
            font-weight: bold;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* Tombol Halaman Aktif (Hitam) */
        .page-item.active .page-link {
            background: #333;
            color: white;
            border-color: #333;
        }

        /* Efek Hover */
        .page-item .page-link:hover {
            background: white;
            transform: scale(1.1);
        }

        /* Sembunyikan tombol disabled (biar rapi) */
        .page-item.disabled .page-link {
            opacity: 0.5;
            pointer-events: none;
        }
        
        /* Hilangkan panah ikon bawaan svg yang kadang kegedean */
        .page-link svg {
            width: 15px; 
            height: 15px;
        } 
        
        /* --- 9. TOMBOL AUTH (LOGIN/LOGOUT) --- */
        .auth-container {
            position: absolute; 
            top: 20px; 
            right: 20px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .auth-link, .btn-logout {
            text-decoration: none; 
            color: white; 
            background: rgba(0,0,0,0.3); 
            padding: 8px 15px; 
            border-radius: 20px; 
            font-weight: bold;
            backdrop-filter: blur(5px);
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
        }
        
        .auth-link:hover, .btn-logout:hover { background: rgba(0,0,0,0.6); }
        
        .user-greet {
            color: white; 
            font-weight: 600; 
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
            font-size: 0.9em;
        }

    </style>
</head>
<body>

    <div class="auth-container">
        @auth
            @if(Auth::user()->role == 'admin')
                <a href="{{ route('dashboard') }}" class="auth-link" style="background: #e67e22; margin-right: 5px;">
                    Dashboard 📊
                </a>
            @endif
            
            <span class="user-greet">Halo, {{ Auth::user()->name }}! 👋</span>
            
            <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout" title="Keluar">Logout 🚪</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="auth-link">Login 🔒</a>
        @endguest
    </div>

    <div class="glass-container">
        <h1>✨ Buku Tamu ✨</h1>
        
        <script>
            // Alert Sukses
            @if(session('sukses'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('sukses') }}",
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif

            // Alert Error Global
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    background: '#fff',
                });
            @endif

            // Fungsi Pop-up Konfirmasi Hapus
            function konfirmasiHapus(id) {
                Swal.fire({
                    title: 'Yakin mau hapus?',
                    text: "Pesan ini bakal hilang selamanya lho!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Gak jadi'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.querySelector('.form-hapus-' + id).submit();
                    }
                })
            }
        </script>

        <form action="{{ route('sapa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <input type="text" name="nama_user" placeholder="Nama Kamu Siapa?" value="{{ old('nama_user') }}" autocomplete="off">
            @error('nama_user') <span class="error-msg">⚠️ {{ $message }}</span> @enderror

            <textarea name="ucapan_user" placeholder="Tulis pesan rahasia..." rows="3">{{ old('ucapan_user') }}</textarea>
            @error('ucapan_user') <span class="error-msg">⚠️ {{ $message }}</span> @enderror
            
            <div style="margin-top: 15px;">
                <label>Upload Foto Selfie (Opsional):</label>
                <input type="file" name="foto_user" accept="image/*">
                @error('foto_user') <span class="error-msg">⚠️ {{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pesan 🚀</button>
        </form>

        <hr style="border: 0; border-top: 1px dashed rgba(255,255,255,0.5); margin: 30px 0;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h2>Daftar Pesan</h2>
            
            <form action="/sapa" method="GET" style="display: flex; gap: 5px;">
                <input type="text" name="cari" placeholder="Cari nama..." 
                       value="{{ request('cari') }}" 
                       style="width: 150px; padding: 8px; margin: 0; font-size: 0.9em;">
                <button type="submit" class="btn" style="background: #333; color: white; padding: 8px 15px; border-radius: 10px; margin: 0;">🔍</button>
            </form>
        </div>

        @foreach($tamu as $item)
            <div class="tamu-card">
                
                @auth
                    <div class="actions">
                        <a href="{{ route('pesan.edit', $item->id) }}" class="btn action-btn btn-edit">Edit</a>
                        
                        <form action="{{ route('pesan.hapus', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn action-btn btn-hapus" onclick="konfirmasiHapus('{{ $item->id }}')">X</button>
                        </form>
                    </div>
                @endauth

                @if($item->foto)
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Tamu" class="tamu-foto">
                @endif

                <div class="tamu-nama">{{ $item->nama }}</div>
                <div class="tamu-ucapan">"{{ $item->ucapan }}"</div>

                @if($item->balasan)
                    <div style="margin-top: 10px; background: rgba(255,255,255,0.7); padding: 10px; border-radius: 8px; border-left: 4px solid #333; font-size: 0.9em; color: #333;">
                        <strong>Admin Membalas:</strong><br>
                        {{ $item->balasan }}
                    </div>
                @endif
                <div class="tamu-waktu">🕒 {{ $item->created_at->diffForHumans() }}</div>
                <div class="tamu-waktu">🕒 {{ $item->created_at->diffForHumans() }}</div>
            </div>
        @endforeach

        <div class="pagination-wrapper">
            {{ $tamu->links() }}
        </div>
    </div>

</body>
</html>