@extends('layout.admin')

@section('content')
<div class="card shadow">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">👥 Manajemen Pengguna</h5>
    </div>
    
    <div class="card-body">
        @if(session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="15%">Role</th>
                        <th width="15%">Bergabung</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $u)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>
                        
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($u->name) }}&background=random&size=32" class="rounded-circle me-2">
                                <span class="fw-bold">{{ $u->name }}</span>
                            </div>
                        </td>
                        
                        <td>{{ $u->email }}</td>
                        
                        <td>
                            @if($u->role == 'admin')
                                <span class="badge bg-primary">👑 Admin</span>
                            @else
                                <span class="badge bg-secondary">Warga Biasa</span>
                            @endif
                        </td>

                        <td>{{ $u->created_at->format('d M Y') }}</td>

                        <td>
                            @if($u->id != Auth::id())
                                <div class="d-flex gap-1">
                                    
                                    <form action="{{ route('user.role', $u->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        @if($u->role == 'user')
                                            <button type="submit" class="btn btn-sm btn-success" title="Jadikan Admin">
                                                <i class="bi bi-arrow-up-circle"></i> Promote
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-warning text-white" title="Turunkan jadi User">
                                                <i class="bi bi-arrow-down-circle"></i> Demote
                                            </button>
                                        @endif
                                    </form>

                                    <form action="{{ route('user.hapus', $u->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus User">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted small fst-italic">(Akun Saya)</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection