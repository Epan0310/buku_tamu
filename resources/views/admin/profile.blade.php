@extends('layout.admin')

@section('content')
<div class="container-fluid p-0">
    <h3 class="mb-4 fw-bold text-dark">⚙️ Pengaturan Akun</h3>

    @if(session('sukses'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <strong>Berhasil!</strong> {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <form action="{{ route('profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-header bg-primary bg-gradient text-white py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-person-circle me-2"></i> Edit Biodata</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="text-center mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&size=100" class="rounded-circle shadow-sm border border-3 border-white">
                            <div class="mt-2 text-muted small">Avatar dibuat otomatis dari nama</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control form-control-lg" value="{{ Auth::user()->name }}">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Alamat Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" value="{{ Auth::user()->email }}">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Jabatan / Role</label>
                            <input type="text" class="form-control bg-light" value="{{ strtoupper(Auth::user()->role) }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100 rounded-4">
                    <div class="card-header bg-danger bg-gradient text-white py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2"></i> Keamanan</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div class="small">
                                Kosongkan kolom di bawah ini jika tidak ingin mengganti password.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Password Lama</label>
                            <input type="password" name="password_lama" class="form-control form-control-lg" placeholder="Masukkan password saat ini...">
                            </div>

                        <hr class="my-4 text-muted">

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Password Baru</label>
                            <input type="password" name="password_baru" class="form-control form-control-lg" placeholder="Minimal 6 karakter">
                            @error('password_baru') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Ulangi Password Baru</label>
                            <input type="password" name="password_baru_confirmation" class="form-control form-control-lg" placeholder="Ketik ulang password baru">
                        </div>
                    </div>
                </div>
            </div>

        </div> 

        <div class="card border-0 shadow-sm mt-4 rounded-4">
            <div class="card-body p-3 d-flex justify-content-end align-items-center bg-light rounded-4">
                <span class="text-muted me-3 fst-italic small">Pastikan data yang dimasukkan sudah benar.</span>
                <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold rounded-pill">
                    <i class="bi bi-save2-fill me-2"></i> Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>
@endsection