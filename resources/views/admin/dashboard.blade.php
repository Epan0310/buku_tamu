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
                    <h6 class="text-muted mb-1 small text-uppercase fw-bold">Status Kamu</h6>
                    <h2 class="mb-0 fw-bold text-dark text-capitalize">{{ Auth::user()->role }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white py-3 border-bottom border-light">
        <h6 class="mb-0 fw-bold text-dark">
            <i class="bi bi-graph-up-arrow me-2 text-primary"></i> Statistik Kunjungan (7 Hari Terakhir)
        </h6>
    </div>
    <div class="card-body">
        <div style="height: 300px;">
            <canvas id="tamuChart"></canvas>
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
                        <th class="ps-4 py-3 text-uppercase text-muted small fw-bold">Nama</th>
                        <th class="py-3 text-uppercase text-muted small fw-bold">Pesan</th>
                        <th class="pe-4 py-3 text-end text-uppercase text-muted small fw-bold">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesan_terbaru as $p)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                @if($p->foto)
                                    <img src="{{ asset('storage/' . $p->foto) }}" class="rounded-circle me-2" width="30" height="30" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-weight: bold; font-size: 0.8rem;">
                                        {{ substr($p->nama, 0, 1) }}
                                    </div>
                                @endif
                                <span class="fw-bold text-dark small">{{ $p->nama }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="text-secondary small">{{ Str::limit($p->ucapan, 50) }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <small class="text-muted">{{ $p->created_at->diffForHumans() }}</small>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('tamuChart');

        // Cek jika variabel dari controller ada datanya
        const labels = {!! json_encode($labels ?? []) !!};
        const data = {!! json_encode($data_grafik ?? []) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Tamu',
                    data: data,
                    borderWidth: 2,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>

@endsection