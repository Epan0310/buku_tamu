<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* CSS Khusus Cetak: Sembunyikan tombol saat di-print */
        @media print {
            .no-print { display: none; }
        }
        body { background: white; font-family: 'Times New Roman', Times, serif; }
    </style>
</head>
<body onload="window.print()"> <div class="container mt-4">
        
        <div class="text-center mb-4">
            <h2 class="fw-bold">LAPORAN BUKU TAMU</h2>
            <p>Guestbook App Pro • Tanggal Cetak: {{ date('d-m-Y') }}</p>
            <hr style="border: 2px solid black;">
        </div>

        <div class="no-print mb-3">
            <a href="{{ route('dashboard.pesan') }}" class="btn btn-secondary">⬅️ Kembali ke Dashboard</a>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Lagi</button>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
                <tr class="table-dark">
                    <th width="5%">No</th>
                    <th width="20%">Waktu</th>
                    <th width="25%">Nama Tamu</th>
                    <th>Pesan / Ucapan</th>
                    <th width="20%">Status Balasan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesan as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td class="fw-bold">{{ $p->nama }}</td>
                    <td>{{ $p->ucapan }}</td>
                    <td>
                        @if($p->balasan)
                            ✅ Sudah Dibalas
                        @else
                            ❌ Belum
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-end mt-5">
            <div class="text-center" style="width: 200px;">
                <p>Mengetahui,</p>
                <br><br><br>
                <p class="fw-bold text-decoration-underline">{{ Auth::user()->name }}</p>
                <p>Administrator</p>
            </div>
        </div>

    </div>

</body>
</html>