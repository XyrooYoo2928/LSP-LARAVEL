<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">Perpustakaan</h4>

        <ul class="nav nav-pills flex-column">

            <li class="nav-item mb-2">
                <a href="{{ auth()->user()->role === 'admin' ? url('/admin/dashboard') : url('/siswa/dashboard') }}"
                   class="nav-link text-white {{ request()->is('*dashboard*') ? 'active bg-primary' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            @if(auth()->user()->role === 'admin')
            <li class="nav-item mb-2">
                <a href="/admin/anggota"
                   class="nav-link text-white {{ request()->is('admin/anggota*') ? 'active bg-primary' : '' }}">
                    <i class="fas fa-users me-2"></i> Anggota
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('buku.index') }}"
                   class="nav-link text-white {{ request()->is('buku*') ? 'active bg-primary' : '' }}">
                    <i class="fas fa-book me-2"></i> Buku
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('admin.transaksi.index') }}"
                   class="nav-link text-white {{ request()->is('admin/transaksi*') ? 'active bg-primary' : '' }}">
                    <i class="fas fa-exchange-alt me-2"></i> Peminjaman
                </a>
            </li>
            @endif

            @if(auth()->user()->role === 'siswa')
            <li class="nav-item mb-2">
                <a href="{{ route('transaksi.index') }}"
                   class="nav-link text-white {{ request()->is('transaksi*') ? 'active bg-primary' : '' }}">
                    <i class="fas fa-book-reader me-2"></i> Pinjam Buku
                </a>
            </li>
            @endif
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">

        <!-- Topbar -->
        <nav class="navbar navbar-light bg-light px-4">
            <span class="navbar-brand mb-0 h5">
                @yield('page-title', 'Dashboard')
            </span>

            <div class="d-flex align-items-center gap-3">
                <span>
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        </nav>

        <!-- Content -->
        <div class="p-4">
            @yield('content')
        </div>

    </div>
</div>

</body>
</html>