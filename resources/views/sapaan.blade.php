<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital - GuestPro</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* --- SETUP PROFESSIONAL --- */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            padding-bottom: 50px;
        }

        /* Navbar Sederhana */
        .navbar-custom {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            padding: 15px 0;
            margin-bottom: 40px;
        }
        .brand-logo {
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Kartu Utama (Form) */
        .main-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 40px;
        }

        /* Input Styling */
        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        .form-control-custom:focus {
            background-color: white;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        /* Tombol Utama */
        .btn-primary-custom {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            border: none;
            width: 100%;
            transition: 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }

        /* List Pesan (Timeline Style) */
        .message-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .message-card:hover {
            border-color: #bfdbfe;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .avatar-placeholder {
            width: 50px; height: 50px;
            background: #e0f2fe;
            color: #0284c7;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        /* Balasan Admin */
        .admin-reply {
            background-color: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        /* --- Pagination Rapi --- */
        .pagination { justify-content: center; margin-top: 30px; gap: 5px; }
        .page-link {
            border-radius: 8px !important;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-weight: 600;
            padding: 8px 16px;
        }
        .page-item.active .page-link {
            background-color: #2563eb;
            border-color: #2563eb;
            color: white;
        }
        .page-link:hover { background-color: #f1f5f9; color: #2563eb; }

        /* Actions Button (PERBAIKAN: Tidak lagi absolute) */
        .action-btn-group {
            display: flex;
            gap: 5px;
        }
        .btn-icon {
            padding: 4px 8px;
            font-size: 0.8rem;
            border-radius: 6px;
            transition: 0.2s;
        }
        .btn-icon:hover {
            background-color: #f1f5f9;
            transform: scale(1.05);
        }

        /* Auth Button di Pojok */
        .auth-corner { font-size: 0.9rem; }
        .auth-corner a { text-decoration: none; color: #475569; font-weight: 600; }
        .auth-corner a:hover { color: #2563eb; }
    </style>
</head>
<body>

    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="/" class="brand-logo">
                <div style="width:32px; height:32px; background:#2563eb; border-radius:8px; display:flex; align-items:center; justify-content:center; color:white;">
                    <i class="bi bi-journal-text small"></i>
                </div>
                GuestPro
            </a>
            
            <div class="auth-corner">
                @auth
                    <span class="me-3 text-muted">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-warning text-white me-2 fw-bold"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    @endif
                    
                    <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger border-0">Logout <i class="bi bi-box-arrow-right"></i></button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login Admin <i class="bi bi-arrow-right"></i></a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 800px;">

        <div class="main-card">
            <h3 class="fw-bold mb-1 text-dark">Buku Tamu Digital ✍️</h3>
            <p class="text-muted mb-4">Silakan isi form di bawah untuk meninggalkan pesan.</p>

            <form action="{{ route('sapa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-secondary">Nama Lengkap</label>
                        <input type="text" name="nama_user" class="form-control form-control-custom" placeholder="Contoh: Budi Santoso" value="{{ old('nama_user') }}">
                        @error('nama_user') <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small> @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small text-secondary">Foto Selfie (Opsional)</label>
                        <input type="file" name="foto_user" class="form-control form-control-custom" accept="image/*">
                        @error('foto_user') <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-secondary">Pesan / Ucapan</label>
                    <textarea name="ucapan_user" rows="3" class="form-control form-control-custom" placeholder="Tulis ucapan selamat atau pesan kesan Anda di sini...">{{ old('ucapan_user') }}</textarea>
                    @error('ucapan_user') <small class="text-danger fw-bold mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                </button>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">💬 Pesan Terbaru</h5>
            <form action="/sapa" method="GET" class="d-flex gap-2">
                <input type="text" name="cari" class="form-control form-control-sm px-3 border-0 shadow-sm" style="min-width: 200px;" placeholder="Cari nama tamu..." value="{{ request('cari') }}">
                <button type="submit" class="btn btn-sm btn-white shadow-sm border"><i class="bi bi-search"></i></button>
            </form>
        </div>

        @forelse($tamu as $item)
            <div class="message-card">
                <div class="d-flex gap-3 align-items-start">
                    
                    <div class="flex-shrink-0">
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" class="rounded-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            <div class="avatar-placeholder rounded-3">
                                {{ substr($item->nama, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <div class="flex-grow-1">
                        
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">{{ $item->nama }}</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock me-1"></i> {{ $item->created_at->diffForHumans() }}
                                </small>
                            </div>

                            @auth
                                <div class="action-btn-group">
                                    <a href="{{ route('pesan.edit', $item->id) }}" class="btn btn-sm btn-light border text-primary btn-icon" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form id="form-hapus-{{ $item->id }}" action="{{ route('pesan.hapus', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-light border text-danger btn-icon" onclick="konfirmasiHapus('{{ $item->id }}')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endauth
                        </div>
                        
                        <p class="text-secondary mb-0" style="line-height: 1.6; font-size: 0.95rem;">
                            "{{ $item->ucapan }}"
                        </p>

                        @if($item->balasan)
                            <div class="admin-reply d-flex gap-2 align-items-start">
                                <i class="bi bi-patch-check-fill text-primary mt-1 fs-6"></i>
                                <div>
                                    <strong class="d-block text-dark small mb-1">Respon Admin</strong>
                                    <span class="text-secondary">{{ $item->balasan }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-chat-square-dots fs-1 mb-3 d-block opacity-25"></i>
                <p>Belum ada pesan. Jadilah yang pertama mengirim!</p>
            </div>
        @endforelse

        <div class="mt-4 mb-5">
            {{ $tamu->links() }}
        </div>

    </div>

    <script>
        // Alert Sukses
        @if(session('sukses'))
            Swal.fire({
                icon: 'success', title: 'Berhasil!', text: "{{ session('sukses') }}",
                showConfirmButton: false, timer: 2000,
                confirmButtonColor: '#2563eb'
            });
        @endif

        // Konfirmasi Hapus
        function konfirmasiHapus(id) {
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Pesan ini bakal hilang selamanya lho!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', // Merah
                cancelButtonColor: '#64748b', // Abu-abu
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Gak jadi'
            }).then((result) => {
                if (result.isConfirmed) {
                    // CARA BARU: Panggil form berdasarkan ID-nya langsung
                    document.getElementById('form-hapus-' + id).submit();
                }
            })
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>