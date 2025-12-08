<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GuestPro - Solusi Buku Tamu Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --dark: #0f172a;
        }
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: var(--dark); overflow-x: hidden; }

        /* NAVBAR */
        .navbar { background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); }
        
        /* HERO SECTION */
        .hero {
            padding: 100px 0 80px;
            background: radial-gradient(circle at top right, #dbeafe 0%, transparent 40%),
                        radial-gradient(circle at bottom left, #e0e7ff 0%, transparent 40%);
        }
        .hero h1 { font-weight: 800; letter-spacing: -1px; line-height: 1.1; }
        
        /* CARDS */
        .use-case-card {
            background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 30px;
            transition: 0.3s; height: 100%;
        }
        .use-case-card:hover { transform: translateY(-5px); border-color: var(--primary); box-shadow: 0 10px 30px rgba(37, 99, 235, 0.1); }
        .icon-box {
            width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin-bottom: 20px;
        }

        /* STEPS */
        .step-number {
            width: 40px; height: 40px; background: var(--primary); color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; margin-bottom: 15px;
        }

        /* FOOTER */
        footer { background: var(--dark); color: #94a3b8; padding: 60px 0 30px; }
        footer a { color: #cbd5e1; text-decoration: none; }
        footer a:hover { color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
                <div style="width:30px; height:30px; background:var(--primary); border-radius:6px; color:white; display:grid; place-items:center;"><i class="bi bi-journal-text small"></i></div>
                GuestPro
            </a>
            <div class="ms-auto">
                <a href="{{ route('sapa.index') }}" class="btn btn-dark rounded-pill px-4 fw-bold small">Lihat Demo</a>
            </div>
        </div>
    </nav>

    <section class="hero text-center">
        <div class="container">
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill mb-4 small fw-bold">
                ✨ Cara Baru Mencatat Tamu
            </span>
            <h1 class="display-4 mb-4">Tinggalkan Buku Tamu Kertas.<br>Beralih ke <span class="text-primary">Digital.</span></h1>
            <p class="lead text-muted mx-auto mb-5" style="max-width: 600px;">
                GuestPro membantu Anda mencatat kehadiran tamu secara modern, rapi, dan otomatis. 
                Cocok untuk pernikahan, acara kantor, hingga seminar.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('sapa.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                    Coba Demo Gratis <i class="bi bi-arrow-right ms-2"></i>
                </a>
                <a href="#kegunaan" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold bg-white">
                    Pelajari Dulu
                </a>
            </div>
            
            <div class="mt-5 mx-auto rounded-4 shadow-lg overflow-hidden border" style="max-width: 900px;">
                <img src="https://placehold.co/900x450/f8fafc/cbd5e1?text=Preview+Dashboard+Aplikasi" class="img-fluid" alt="App Dashboard">
            </div>
        </div>
    </section>

    <section id="kegunaan" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase ls-1">Konteks Penggunaan</h6>
                <h2 class="fw-bold">Satu Aplikasi, Banyak Fungsi</h2>
                <p class="text-muted">Jangan bingung, aplikasi ini dirancang fleksibel untuk berbagai kebutuhan.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="use-case-card">
                        <div class="icon-box bg-danger bg-opacity-10 text-danger"><i class="bi bi-heart-fill"></i></div>
                        <h4>Wedding & Resepsi</h4>
                        <p class="text-muted">Gantikan buku tamu konvensional. Tamu bisa kirim ucapan doa plus foto selfie mereka. Laporan tamu jadi kenang-kenangan digital yang manis.</p>
                        <ul class="list-unstyled small text-secondary mt-3">
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-danger me-2"></i>Upload Foto Selfie</li>
                            <li><i class="bi bi-check-circle-fill text-danger me-2"></i>Ucapan Doa & Pesan</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="use-case-card">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-building-fill"></i></div>
                        <h4>Kantor & Lobby</h4>
                        <p class="text-muted">Sistem resepsionis modern. Catat siapa yang datang, menemui siapa, dan keperluannya apa. Data tersimpan aman di database, bukan di buku tulis.</p>
                        <ul class="list-unstyled small text-secondary mt-3">
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-primary me-2"></i>Data Pengunjung Rapi</li>
                            <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Export Laporan Bulanan</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="use-case-card">
                        <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-mic-fill"></i></div>
                        <h4>Seminar & Workshop</h4>
                        <p class="text-muted">Registrasi peserta anti-antri. Cukup scan QR Code, isi data diri, selesai. Panitia bisa memantau jumlah peserta yang hadir secara real-time.</p>
                        <ul class="list-unstyled small text-secondary mt-3">
                            <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Absensi Cepat (QR)</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Statistik Real-time</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: #f8fafc;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0">
                    <h2 class="fw-bold mb-4">Semudah Scan, Isi, & Selesai.</h2>
                    <p class="text-muted mb-4">Tidak perlu download aplikasi. Tamu Anda hanya butuh kamera HP dan browser.</p>
                    
                    <div class="d-flex mb-4">
                        <div class="me-3"><div class="step-number">1</div></div>
                        <div>
                            <h5 class="fw-bold">Scan QR Code</h5>
                            <p class="text-muted small">Panitia mencetak QR Code dari dashboard dan menaruhnya di meja depan.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-3"><div class="step-number">2</div></div>
                        <div>
                            <h5 class="fw-bold">Isi Data & Selfie</h5>
                            <p class="text-muted small">Tamu mengisi nama, pesan, dan mengambil foto selfie sebagai bukti kehadiran.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="me-3"><div class="step-number">3</div></div>
                        <div>
                            <h5 class="fw-bold">Data Masuk Otomatis</h5>
                            <p class="text-muted small">Nama tamu langsung muncul di layar Admin dan tersimpan di database.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 offset-md-1">
                    <div class="bg-white p-4 rounded-4 shadow border d-flex flex-column align-items-center justify-content-center" style="min-height: 300px;">
                        
                        <div class="p-2 border rounded-3 bg-white">
                            {{--
                                Penjelasan Kode QR:
                                - size(200): Ukuran QR Code 200px
                                - color(37, 99, 235): Warnanya BIRU (sesuai tema kita)
                                - generate(url('/')): Isinya adalah link halaman depan website ini
                            --}}
                            {!! QrCode::size(200)->color(37, 99, 235)->generate(url('/')) !!}
                        </div>
                        <p class="mt-4 text-primary fw-bold mb-0">Scan untuk Coba di HP!</p>
                        <small class="text-muted">Arahkan kamera Anda ke kode di atas.</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-journal-text"></i> GuestPro
                    </h5>
                    <p class="small opacity-75">
                        Platform manajemen buku tamu digital #1 untuk mendigitalkan acara Anda. 
                        Simpel, Elegan, dan Efisien.
                    </p>
                </div>
                <div class="col-md-2 offset-md-3">
                    <h6 class="text-white fw-bold mb-3">Produk</h6>
                    <ul class="list-unstyled small opacity-75 d-grid gap-2">
                        <li><a href="#">Fitur</a></li>
                        <li><a href="#">Harga</a></li>
                        <li><a href="#">Demo</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold mb-3">Admin Area</h6>
                    <ul class="list-unstyled small opacity-75 d-grid gap-2">
                        @auth
                            <li><a href="{{ route('dashboard') }}">Dashboard Saya</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Login Admin</a></li>
                            <li><a href="{{ route('daftar') }}">Daftar Baru</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="border-top border-secondary border-opacity-25 mt-5 pt-4 text-center small opacity-50">
                &copy; {{ date('Y') }} GuestPro Digital. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>