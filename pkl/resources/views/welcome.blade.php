<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/bootstrap.min.js') }}">
</head>
<body>
    
    <div class="container text-center mt-5">
        <h1 class="display-4 fw-bold">Sistem Informasi PKL</h1>
    <p class="lead text-muted">Selamat datang di Platform Pengajuan & Pemetaan Siswa PKL SMKN 2 Kraksaan.</p>
    
    <div class="mt-4">
        @auth
            <!-- Jika user sudah login, arahkan ke dashboard masing-masing -->
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('tempat-pkl.index') }}" class="btn btn-primary btn-lg">Masuk ke Dashboard Admin</a>
            @elseif(Auth::user()->role === 'guru')
                <a href="{{ route('pemetaan-pkl.index') }}" class="btn btn-primary btn-lg">Masuk ke Dashboard Guru</a>
            @elseif(Auth::user()->role === 'siswa')
                <a href="{{ route('pengajuan-pkl.index') }}" class="btn btn-primary btn-lg">Masuk ke Dashboard Siswa</a>
            @endif
        @else
            <!-- Jika belum login, tampilkan tombol login -->
            <a href="{{ route('login') }}" class="btn btn-success btn-lg px-4 fw-bold">Login Aplikasi</a>
        @endauth
    </div>
</div>
    </body>
    </html>