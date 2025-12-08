<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesan - GuestPro</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9; /* Abu-abu muda clean */
            color: #334155;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Kartu Edit */
        .edit-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 40px;
            width: 100%;
            max-width: 600px; /* Sedikit lebih lebar biar lega */
            border: 1px solid #e2e8f0;
        }

        /* Input Styling */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }
        
        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
            font-size: 0.95rem;
        }
        .form-control-custom:focus {
            background-color: white;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        /* Area Khusus Admin */
        .admin-section {
            background-color: #eff6ff; /* Biru sangat muda */
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .admin-label {
            color: #2563eb;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Preview Foto */
        .photo-preview-container {
            position: relative;
            display: inline-block;
            margin-bottom: 15px;
        }
        .photo-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* Tombol */
        .btn-save {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            padding: 12px 25px;
            border-radius: 50px;
            border: none;
            transition: 0.3s;
        }
        .btn-save:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }

        .btn-cancel {
            color: #64748b;
            font-weight: 600;
            text-decoration: none;
            padding: 12px 20px;
            transition: 0.3s;
        }
        .btn-cancel:hover { color: #0f172a; }

    </style>
</head>
<body>

    <div class="edit-card">
        
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="fw-bold text-dark mb-0">✏️ Edit Pesan</h3>
            <a href="{{ route('sapa.index') }}" class="btn-close" aria-label="Close"></a>
        </div>

        <form action="{{ route('pesan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Pengirim</label>
                <input type="text" name="nama_user" class="form-control form-control-custom" value="{{ old('nama_user', $data->nama) }}" placeholder="Nama Lengkap">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Isi Pesan</label>
                <textarea name="ucapan_user" rows="4" class="form-control form-control-custom" placeholder="Tulis pesan...">{{ old('ucapan_user', $data->ucapan) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label d-block">Foto Selfie</label>
                
                @if($data->foto)
                    <div class="photo-preview-container">
                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Lama" class="photo-preview">
                        <span class="badge bg-secondary position-absolute top-0 start-100 translate-middle rounded-pill">Lama</span>
                    </div>
                @endif

                <input type="file" name="foto_user" class="form-control form-control-custom" accept="image/*">
                <small class="text-muted" style="font-size: 0.8rem;">*Biarkan kosong jika tidak ingin mengubah foto.</small>
            </div>

            @if(Auth::user()->role == 'admin')
                <div class="admin-section">
                    <label class="form-label admin-label mb-2">
                        <i class="bi bi-patch-check-fill"></i> Balasan Admin
                    </label>
                    <textarea name="balasan_admin" rows="3" class="form-control bg-white border-primary border-opacity-25" placeholder="Tulis balasan untuk tamu ini...">{{ old('balasan_admin', $data->balasan) }}</textarea>
                    <small class="text-primary opacity-75 mt-1 d-block">Balasan ini akan muncul di bawah pesan tamu.</small>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mt-4 pt-2 border-top">
                <a href="{{ route('sapa.index') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save shadow-sm">
                    <i class="bi bi-save me-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

</body>
</html>