<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Guestbook Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .wrapper { display: flex; flex: 1; }
        .sidebar { min-width: 250px; background: #343a40; color: white; min-height: 100vh; }
        .sidebar a { color: #cfd2d6; text-decoration: none; padding: 15px; display: block; border-bottom: 1px solid #4b545c; }
        .sidebar a:hover { background: #495057; color: white; }
        .sidebar .active { background: #0d6efd; color: white; }
        .content { flex: 1; padding: 20px; background: #f8f9fa; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <h4 class="text-center py-4 border-bottom border-secondary">🔥 Admin Panel</h4>
        
        <a href="/dashboard" class="{{ Request::is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        
        <a href="/sapa" target="_blank">
            <i class="bi bi-globe me-2"></i> Lihat Website Utama
        </a>

        <a href="{{ route('dashboard.pesan') }}" class="{{ Request::is('dashboard/pesan*') ? 'active' : '' }}">
            <i class="bi bi-envelope-paper me-2"></i> Kelola Pesan
        </a>

        <a href="{{ route('dashboard.users') }}" class="{{ Request::is('dashboard/users*') ? 'active' : '' }}">
            <i class="bi bi-people me-2"></i> Kelola User
        </a>

        <a href="{{ route('dashboard.profil') }}" class="{{ Request::is('dashboard/profil') ? 'active' : '' }}">
            <i class="bi bi-gear-fill me-2"></i> Pengaturan Akun
        </a>

        <a href="{{ route('dashboard.qrcode') }}" class="{{ Request::is('dashboard/qrcode') ? 'active' : '' }}">
            <i class="bi bi-qr-code-scan me-2"></i> QR Code Tamu
        </a>

        <form action="{{ route('logout') }}" method="POST" class="d-block">
            @csrf
            <button type="submit" class="text-start w-100 bg-transparent border-0 text-white p-3" style="border-bottom: 1px solid #4b545c;">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>
    </div>

    <div class="content">
        <nav class="navbar navbar-light bg-white shadow-sm mb-4 rounded p-3">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">Halo, {{ Auth::user()->name }}! 👋</span>
            </div>
        </nav>

        @yield('content') 
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>