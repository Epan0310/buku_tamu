@extends('layout.admin')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Total Pesan</h5>
                <h1 class="card-text fw-bold">{{ $total_pesan }}</h1>
                <small>Semua pesan masuk</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Pesan Hari Ini</h5>
                <h1 class="card-text fw-bold">{{ $pesan_hari_ini }}</h1>
                <small>Yang baru masuk</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Status Kamu</h5>
                <h2 class="card-text fw-bold">{{ Auth::user()->role }}</h2>
                <small>Role Akun</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mt-4">
    <div class="card-header bg-white fw-bold">
        📊 5 Pesan Terbaru
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Pesan</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesan_terbaru as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td>{{ Str::limit($p->ucapan, 50) }}</td>
                    <td>{{ $p->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

