<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Kita copy style dasar yang sama */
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
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37); width: 100%; max-width: 400px; padding: 40px; text-align: center;
        }
        h1 { color: #fff; margin-bottom: 20px; }
        input { width: 100%; padding: 15px; margin-bottom: 15px; border: none; border-radius: 10px; background: rgba(255, 255, 255, 0.6); outline: none; }
        .btn { padding: 12px 30px; border: none; border-radius: 50px; cursor: pointer; font-weight: bold; background: #333; color: white; width: 100%; transition: 0.3s; }
        .btn:hover { background: #000; transform: scale(1.05); }
        .error { color: #ff4757; font-weight: bold; margin-bottom: 15px; display: block; }
        a { color: white; text-decoration: none; font-size: 0.9em; margin-top: 15px; display: block; }
    </style>
</head>
<body>
    <div class="glass-container">
        <h1>🔒 Login Coyy</h1>
        
        @if(session('error'))
            <span class="error">{{ session('error') }}</span>
        @endif

        <form action="/login" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email Kamu..." required>
            
            <input type="password" name="password" placeholder="Password..." required>
            <button type="submit" class="btn">Masuk</button>
        </form>
        
        <div style="margin-top: 15px; color: white;">
            Belum punya akun? <a href="/daftar" style="text-decoration: underline; display: inline;">Daftar dulu</a>
        </div>
        <a href="/sapa">Kembali ke Home</a>
    </div>
</body>
</html>