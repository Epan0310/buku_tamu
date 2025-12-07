<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GuestPro - Solusi Buku Tamu Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: white;
            padding: 100px 0;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            background: #e7f1ff;
            width: 80px; height: 80px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
        }
        .btn-lg-custom {
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">✨ GuestPro</a>
            
            </div>
    </nav>

    <header class="hero-section text-center mt-5">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">Kelola Tamu Undangan<br>Lebih Profesional</h1>
            <p class="lead mb-5 opacity-75">
                Tinggalkan buku tamu kertas. Beralihlah ke digital.<br>
                Simpan ucapan, foto, dan data tamu dalam satu dashboard canggih.
            </p>
            
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('sapa.index') }}" class="btn btn-light text-primary btn-lg-custom shadow">
                    <i class="bi bi-play-circle-fill me-2"></i> Coba Demo Gratis
                </a>
            </div>
        </div>
    </header>

    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Kenapa Memilih GuestPro?</h2>
                <p class="text-muted">Fitur lengkap untuk kebutuhan event Anda</p>
            </div>

            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 shadow-sm border h-100">
                        <div class="feature-icon"><i class="bi bi-camera-fill"></i></div>
                        <h4>Upload Foto Selfie</h4>
                        <p class="text-muted">Tamu bisa mengirimkan ucapan disertai foto selfie kenang-kenangan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 shadow-sm border h-100">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <h4>Admin Dashboard</h4>
                        <p class="text-muted">Kelola semua pesan, hapus spam, dan balas ucapan langsung dari panel admin.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 shadow-sm border h-100">
                        <div class="feature-icon"><i class="bi bi-file-earmark-pdf-fill"></i></div>
                        <h4>Laporan PDF</h4>
                        <p class="text-muted">Unduh laporan buku tamu lengkap siap cetak hanya dengan satu klik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 text-center">
    <div class="container">
        <small>&copy; {{ date('Y') }} GuestPro. All Rights Reserved.</small>
        
        <div class="mt-2">
            @auth
                <a href="{{ route('dashboard') }}" class="text-secondary text-decoration-none small">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-secondary text-decoration-none small" style="opacity: 0.3;">Admin Area</a>
            @endauth
        </div>
    </div>
</footer>

</body>
</html>