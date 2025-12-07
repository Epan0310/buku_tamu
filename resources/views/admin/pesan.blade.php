@extends('layout.admin')

@section('content')
<div class="card shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">✉️ Manajemen Pesan Tamu</h5>
        
        <a href="{{ route('laporan.cetak') }}" target="_blank" class="btn btn-dark btn-sm">
            <i class="bi bi-printer-fill me-2"></i> Cetak Laporan PDF
        </a>
    </div>
    
    <div class="card-body">
        @if(session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Foto</th>
                        <th width="20%">Nama Pengirim</th>
                        <th>Isi Pesan</th>
                        <th width="15%">Status Balasan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesan as $index => $p)
                    <tr>
                        <td>{{ $pesan->firstItem() + $index }}</td>
                        
                        <td class="text-center">
                            @if($p->foto)
                                <img src="{{ asset('storage/' . $p->foto) }}" width="60" class="rounded" alt="Foto">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        
                        <td class="fw-bold">{{ $p->nama }}</td>
                        <td>{{ Str::limit($p->ucapan, 50) }}</td> <td>
                            @if($p->balasan)
                                <span class="badge bg-success">Sudah Dibalas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Dibalas</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('pesan.edit', $p->id) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('pesan.hapus', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus pesan ini dari database?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $pesan->links() }}
        </div>
    </div>
</div>
@endsection