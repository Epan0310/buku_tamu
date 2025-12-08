@extends('layout.admin')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        
        <div class="card shadow border-0 rounded-4">
            <div class="card-header bg-white py-3 text-center border-0">
                <h5 class="fw-bold mb-0 text-dark">📱 Scan Me</h5>
                <small class="text-muted">QR Code untuk Halaman Buku Tamu</small>
            </div>
            
            <div class="card-body text-center py-5">
                
                <div class="p-4 bg-white shadow-sm d-inline-block rounded-4 border">
                    {!! QrCode::size(250)->color(37, 99, 235)->generate($url) !!}
                </div>

                <div class="mt-4">
                    <h5 class="fw-bold text-primary">{{ $url }}</h5>
                    <p class="text-muted small">
                        Arahkan kamera HP ke kode di atas untuk mengisi buku tamu.
                    </p>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2 justify-content-center no-print">
                    <button onclick="window.print()" class="btn btn-primary btn-lg fw-bold rounded-pill px-4">
                        <i class="bi bi-printer-fill me-2"></i> Cetak QR
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg fw-bold rounded-pill px-4 text-muted">
                        Kembali
                    </a>
                </div>

            </div>
        </div>

        <div class="alert alert-warning mt-4 d-flex align-items-start shadow-sm border-0 no-print">
            <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
            <div>
                <strong>Catatan Penting:</strong>
                <p class="mb-0 small">
                    Saat ini QR Code mengarah ke <code>localhost</code>. 
                    QR ini <strong>hanya bisa discan oleh HP kamu</strong> jika HP dan Laptop terhubung ke WiFi yang sama (pakai IP Address), atau setelah website ini di-online-kan (Hosting).
                </p>
            </div>
        </div>

    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        .card, .card * { visibility: visible; }
        .card { position: absolute; left: 0; top: 0; width: 100%; border: none !important; shadow: none !important; }
        .no-print { display: none !important; }
        .sidebar, .navbar-top { display: none !important; }
        .content { margin: 0; padding: 0; }
    }
</style>

@endsection