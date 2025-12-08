<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - GuestPro</title>
    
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

        /* Kartu Login/Register */
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            padding: 40px;
            width: 100%;
            max-width: 450px;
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
    </style>
</head>
<body>

    <div class="container">
        <div class="auth-card mx-auto">
            
            <div class="text-center">
                <a href="/" class="brand-logo">
                    <div class="logo-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    GuestPro
                </a>
                <h4 class="fw-bold text-dark">Buat Akun Baru</h4>
                <p class="text-muted small">Bergabung untuk mengelola acara Anda.</p>
            </div>

            <form action="{{ route('daftar') }}" method="POST" class="mt-4">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" name="nama" class="form-control border-start-0 ps-0" placeholder="Contoh: Evan Faadillah" value="{{ old('nama') }}" required>
                    </div>
                    @error('nama') <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email') <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Minimal 6 karakter" required>
                    </div>
                    @error('password') <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Ulangi Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation" class="form-control border-start-0 ps-0" placeholder="Ketik ulang password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary shadow-sm">
                    Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </div>

        </div>
    </div>

</body>
</html>