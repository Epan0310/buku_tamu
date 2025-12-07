<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* Style Asli Dipertahankan dan Ditambah Dikit */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background: linear-gradient(45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex; justify-content: center; align-items: center; padding: 20px;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .glass-container {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            text-align: center;
        }

        h1 { color: #fff; margin-bottom: 30px; }

        /* Tambahan styling untuk input file dan label */
        input[type="text"], textarea, input[type="file"] {
            width: 100%; padding: 15px; margin-bottom: 15px; border: none; border-radius: 10px; background: rgba(255, 255, 255, 0.6); outline: none; font-size: 16px;
        }
        input[type="file"] { padding: 10px; font-size: 0.9em; }
        .input-label { text-align: left; display: block; color: #fff; margin-bottom: 5px; font-weight: bold; text-shadow: 1px 1px 2px rgba(0,0,0,0.2); }

        .btn { padding: 12px 30px; border: none; border-radius: 50px; cursor: pointer; font-weight: bold; transition: 0.3s; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-save { background: #2ecc71; color: white; }
        .btn-save:hover { background: #27ae60; transform: scale(1.05); }
        .btn-cancel { background: rgba(255,255,255,0.5); color: #333; }
        .btn-cancel:hover { background: white; }

        /* Style untuk preview foto */
        .current-foto-container { margin-bottom: 20px; background: rgba(255,255,255,0.3); padding: 10px; border-radius: 10px; }
        .current-foto { max-width: 100%; height: 150px; object-fit: cover; border-radius: 10px; border: 2px solid #fff; }
        .small-note { font-size: 0.8em; color: #eee; margin-top: -10px; margin-bottom: 15px; display: block; }
    </style>
</head>
<body>

    <div class="glass-container">
        <h1>✏️ Edit Dulu</h1>
        
        <form action="{{ route('pesan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label class="input-label">Nama:</label>
            <input type="text" name="nama_user" value="{{ old('nama_user', $data->nama) }}">
            
            <label class="input-label">Ucapan Tamu:</label>
            <textarea name="ucapan_user" rows="4">{{ old('ucapan_user', $data->ucapan) }}</textarea>

            @if(Auth::user()->role == 'admin')
                <div style="background: rgba(0,0,0,0.1); padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 5px solid #2ecc71;">
                    <label class="input-label" style="color: #2ecc71;">💬 Balasan Kamu (Admin):</label>
                    <textarea name="balasan_admin" rows="3">{{ old('balasan_admin', $data->balasan) }}</textarea>
                </div>
            @endif

            @if($data->foto)
                <div class="current-foto-container">
                    <p style="color: white; margin-bottom: 5px;">Foto Saat Ini:</p>
                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Lama" class="current-foto">
                </div>
            @endif

            <label class="input-label">Ganti Foto (Opsional):</label>
            <input type="file" name="foto_user" accept="image/*">
            <small class="small-note">*Kosongkan jika tidak ingin mengubah foto.</small>
            <br>
            <button type="submit" class="btn btn-save">Simpan Perubahan</button>
            <a href="/sapa" class="btn btn-cancel">Batal</a>
        </form>
    </div>

</body>
</html>