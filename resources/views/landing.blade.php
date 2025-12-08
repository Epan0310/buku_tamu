<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GuestPro - Modern Guestbook Solution</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb; /* Royal Blue */
            --secondary-color: #1e40af; /* Darker Blue */
            --accent-color: #3b82f6;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background-color: #f8fafc; /* Abu-abu sangat muda, bukan putih polos */
            overflow-x: hidden;
        }

        /* --- NAVBAR --- */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .nav-link { font-weight: 500; color: var(--text-dark) !important; }
        .nav-link:hover { color: var(--primary-color) !important; }

        /* --- HERO SECTION (Bagian Atas) --- */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); /* Biru gradasi statis elegan */
            color: white;
            padding: 120px 0 150px;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%); /* Potongan miring di bawah */
        }
        
        /* Elemen Hiasan Background */
        .hero-pattern {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .btn-primary-custom {
            background-color: white;
            color: var(--primary-color);
            font-weight: 700;
            padding: 12px 35px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border: none;
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            background-color: #f1f5f9;
            color: var(--secondary-color);
        }

        /* --- FEATURES (Fitur) --- */
        .feature-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 40px 30px;
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: var(--primary-color);
        }
        .icon-box {
            width: 60px; height: 60px;
            background: #eff6ff;
            color: var(--primary-color);
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        /* --- STATS SECTION --- */
        .stats-section {
            background: white;
            padding: 60px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        .stat-item h3 { font-weight: 800; color: var(--text-dark); font-size: 2.5rem; }

        /* --- FOOTER --- */
        footer {
            background: #0f172a; /* Slate 900 */
            color: #94a3b8;
            padding: 50px 0 20px;
        }
        footer a:hover { color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <div style="width:35px; height:35px; background:var(--primary-color); border-radius:8px; display:flex; align-items:center; justify-content:center; color:white;">
                    <i class="bi bi-journal-text"></i>
                </div>
                <span class="fw-bold" style="color: #0f172a; letter-spacing: -0.5px;">GuestPro</span>
            </a>
            
            <div class="ms-auto">
                <a href="{{ route('sapa.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold">
                    Demo App
                </a>
            </div>
        </div>
    </nav>

    <header class="hero-section d-flex align-items-center">
        <div class="hero-pattern"></div> <div class="container text-center position-relative" style="z-index: 2;">
            <span class="badge bg-white bg-opacity-25 text-white border border-white border-opacity-50 px-3 py-2 rounded-pill mb-4 small">
                🚀 Versi Terbaru v1.0 Sudah Rilis
            </span>
            <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1px; line-height: 1.2;">
                Solusi Buku Tamu Digital <br> Untuk Acara Profesional
            </h1>
            <p class="lead mb-5 opacity-75 mx-auto" style="max-width: 700px;">
                Tingkatkan pengalaman tamu Anda dengan sistem pencatatan digital. 
                Lebih cepat, lebih rapi, dan data tersimpan aman di cloud.
            </p>
            
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('sapa.index') }}" class="btn btn-primary-custom">
                    <i class="bi bi-play-fill me-2"></i> Coba Demo Sekarang
                </a>
                <a href="#fitur" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold border-2">
                    Pelajari Fitur
                </a>
            </div>

            <div class="mt-5 mx-auto p-2 bg-white bg-opacity-10 rounded-4 shadow-lg" style="max-width: 900px; backdrop-filter: blur(5px);">
                <img src="https://placehold.co/900x500/f1f5f9/1e293b?text=Dashboard+Preview+Image" class="img-fluid rounded-3" alt="App Preview">
            </div>
        </div>
    </header>

    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-3 mb-md-0 stat-item">
                    <h3>500+</h3>
                    <p class="text-muted small text-uppercase fw-bold ls-1">Acara Terselenggara</p>
                </div>
                <div class="col-md-4 mb-3 mb-md-0 stat-item">
                    <h3>10k+</h3>
                    <p class="text-muted small text-uppercase fw-bold ls-1">Tamu Terdaftar</p>
                </div>
                <div class="col-md-4 stat-item">
                    <h3>99%</h3>
                    <p class="text-muted small text-uppercase fw-bold ls-1">Klien Puas</p>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-5" style="margin-top: 50px;">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase">Fitur Unggulan</h6>
                <h2 class="fw-bold mb-3">Semua yang Anda Butuhkan</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Kami merancang sistem ini untuk memudahkan panitia acara dan memberikan kesan modern kepada tamu undangan.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box"><i class="bi bi-camera"></i></div>
                        <h4>Selfie Upload</h4>
                        <p class="text-muted">Tamu dapat meninggalkan pesan disertai foto selfie momen bahagia mereka di acara Anda.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box"><i class="bi bi-bar-chart-line"></i></div>
                        <h4>Real-time Dashboard</h4>
                        <p class="text-muted">Pantau jumlah tamu yang hadir secara langsung melalui dashboard admin yang interaktif.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box"><i class="bi bi-file-earmark-pdf"></i></div>
                        <h4>Export Laporan PDF</h4>
                        <p class="text-muted">Tarik data tamu menjadi laporan PDF rapi siap cetak untuk dokumentasi acara.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-5">
                    <h5 class="text-white fw-bold mb-3">GuestPro</h5>
                    <p class="small">Solusi teknologi untuk manajemen acara yang lebih baik. Dibuat dengan cinta dan kode yang rapi.</p>
                </div>
                <div class="col-md-2 offset-md-5">
                    <h6 class="text-white fw-bold mb-3">Akses</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('sapa.index') }}" class="text-decoration-none text-muted small">Demo Aplikasi</a></li>
                        
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small">Dashboard Admin</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-decoration-none text-muted small">Login Admin</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="border-top border-secondary border-opacity-25 mt-4 pt-4 text-center">
                <small>&copy; {{ date('Y') }} GuestPro. Developed by Evan Faadillah.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>