<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Kita pakai CSS yang sama persis kayak Login */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%; animation: gradientBG 15s ease infinite;
            min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px;
        }
        @keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

        .glass-container {
            background: rgba(255, 255, 255, 0.25); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37); width: 100%; max-width: 450px; padding: 40px; text-align: center;
        }
        h1 { color: #fff; margin-bottom: 10px; }
        p { color: #fff; margin-bottom: 20px; font-size: 0.9em; }
        
        input { width: 100%; padding: 15px; margin-bottom: 10px; border: none; border-radius: 10px; background: rgba(255, 255, 255, 0.6); outline: none; }
        
        .btn { padding: 12px 30px; border: none; border-radius: 50px; cursor: pointer; font-weight: bold; background: #333; color: white; width: 100%; transition: 0.3s; margin-top: 10px; }
        .btn:hover { background: #000; transform: scale(1.05); }
        
        .error-msg { color: #ff4757; font-size: 0.8em; text-align: left; display: block; margin-bottom: 10px; font-weight: bold; }
        
        a { color: white; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="glass-container">
        <h1>🚀 Daftar Akun</h1>
        <p>Gabung komunitas kita sekarang!</p>

        <form action="/daftar" method="POST">
            @csrf
            
            <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}">
            @error('nama') <span class="error-msg">⚠️ {{ $message }}</span> @enderror

            <input type="email" name="email" placeholder="Alamat Email" value="{{ old('email') }}">
            @error('email') <span class="error-msg">⚠️ {{ $message }}</span> @enderror

            <input type="password" name="password" placeholder="Password Baru">
            @error('password') <span class="error-msg">⚠️ {{ $message }}</span> @enderror

            <input type="password" name="password_confirmation" placeholder="Ulangi Password">

            <button type="submit" class="btn">Daftar Sekarang</button>
        </form>

        <div style="margin-top: 20px; color: white; font-size: 0.9em;">
            Sudah punya akun? <a href="/login" style="text-decoration: underline;">Login di sini</a>
        </div>
    </div>
</body>
</html>