<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GuestPro</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9; /* Abu-abu muda clean */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Kartu Login */
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            padding: 40px;
            width: 100%;
            max-width: 400px; /* Sedikit lebih kecil dari register biar compact */
            border: 1px solid #e2e8f0;
        }

        /* Logo Branding */
        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            color: #0f172a;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.5rem;
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }

        /* Input Styling */
        .form-control {
            padding: 12px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }
        .form-control:focus {
            background-color: white;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* Tombol */
        .btn-primary {
            background-color: #2563eb;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
        }

        .auth-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
            color: #64748b;
        }
        .auth-footer a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-footer a:hover { text-decoration: underline; }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 0.85rem;
            color: #94a3b8;
            text-decoration: none;
        }
        .back-link:hover { color: #2563eb; }
    </style>
</head>
<body>

    <div class="container">
        <div class="auth-card mx-auto">
            
            <div class="text-center">
                <a href="/" class="brand-logo">
                    <div class="logo-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    GuestPro
                </a>
                <h4 class="fw-bold text-dark">Selamat Datang</h4>
                <p class="text-muted small">Masuk untuk mengakses Dashboard Admin.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center p-2 mb-3 small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="mt-4">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary shadow-sm">
                    Masuk Sekarang <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>
            </form>

            <div class="auth-footer">
                Belum punya akun? <a href="{{ route('daftar') }}">Daftar Admin Baru</a>
            </div>
            
            <a href="/" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke Depan</a>

        </div>
    </div>

</body>
</html>