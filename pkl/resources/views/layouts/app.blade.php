<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi PKL</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/bootstrap.min.js') }}">
</head>
<body class="bg-light">
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">SI PKL</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Navigasi Menu Berdasarkan Role Pengguna -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <!-- MENU UNTUK ADMIN (Sesuai Poin Wewenang Admin) -->
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('users*') ? 'active fw-bold' : '' }}" href="{{ route('users.index') }}">👤 Kelola User</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('tempat-pkl*') ? 'active fw-bold' : '' }}" href="{{ route('tempat-pkl.index') }}">🏢 Master Tempat PKL</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pantau-pengajuan*') ? 'active fw-bold' : '' }}" href="{{ route('admin.pantau') }}">📊 Pantau Pengajuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('cetak-pemetaan*') ? 'active fw-bold' : '' }}" href="{{ route('admin.cetak') }}">🖨️ Cetak Laporan</a>
                        </li>

                    @elseif(Auth::user()->role === 'guru')
                        <!-- MENU UNTUK GURU -->
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pemetaan-pkl') ? 'active fw-bold' : '' }}" href="{{ route('pemetaan-pkl.index') }}">📋 Validasi Pengajuan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pemetaan-pkl/create') ? 'active fw-bold' : '' }}" href="{{ route('pemetaan-pkl.create') }}">📍 Plotting Manual</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pemetaan-pkl') && !Request::is('pemetaan-pkl/create') ? 'active fw-bold' : '' }}" href="{{ route('pemetaan-pkl.index') }}">📊 Laporan Pemetaan</a>
                        </li>

                    @elseif(Auth::user()->role === 'siswa')
                        <!-- MENU UNTUK SISWA -->
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('pengajuan-pkl*') ? 'active fw-bold' : '' }}" href="{{ route('pengajuan-pkl.index') }}">🏠 Dashboard Siswa</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Informasi Akun & Tombol Logout -->
            @auth
                <div class="d-flex align-items-center">
                    <span class="navbar-text text-white me-3">
                        Halo, <strong>{{ Auth::user()->nama }}</strong> <span class="badge bg-light text-primary text-uppercase">{{ Auth::user()->role }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm px-3">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Notifikasi Pesan Sukses / Gagal -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script href="https://jsdelivr.net"></script>
</body>
</html>
