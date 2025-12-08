@extends('layout.admin')

@section('content')

<div class="row g-4 mb-4">
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 py-2" style="border-radius: 12px;">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-chat-square-text-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold">Total Pesan</h6>
                    <h2 class="mb-0 fw-bold text-dark">{{ $total_pesan }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 py-2" style="border-radius: 12px;">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold">Pesan Hari Ini</h6>
                    <h2 class="mb-0 fw-bold text-dark">{{ $pesan_hari_ini }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 py-2" style="border-radius: 12px;">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; font-size: 1.5rem;">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold">Role Akun</h6>
                    <h2 class="mb-0 fw-bold text-dark text-capitalize">{{ Auth::user()->role }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f1f5f9;">
        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i> 5 Pesan Terbaru</h6>
        <a href="{{ route('dashboard.pesan') }}" class="btn btn-sm btn-light text-primary fw-bold" style="font-size: 0.8rem;">Lihat Semua</a>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-uppercase text-muted small fw-bold" style="font-size: 0.75rem;">Pengirim</th>
                        <th class="py-3 text-uppercase text-muted small fw-bold" style="font-size: 0.75rem;">Isi Pesan</th>
                        <th class="py-3 text-uppercase text-muted small fw-bold" style="font-size: 0.75rem;">Waktu</th>
                        <th class="pe-4 py-3 text-end text-uppercase text-muted small fw-bold" style="font-size: 0.75rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesan_terbaru as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                @if($p->foto)
                                    <img src="{{ asset('storage/' . $p->foto) }}" class="rounded-circle me-2" width="35" height="35" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; font-weight: bold; font-size: 0.8rem;">
                                        {{ substr($p->nama, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $p->nama }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary" style="font-size: 0.9rem;">{{ Str::limit($p->ucapan, 40) }}</span>
                        </td>
                        <td>
                            <small class="text-muted">{{ $p->created_at->diffForHumans() }}</small>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('pesan.edit', $p->id) }}" class="btn btn-sm btn-light text-primary border-0"><i class="bi bi-pencil-square"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection