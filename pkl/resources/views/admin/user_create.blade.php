@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Form Tambah User Baru</h5>
                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm fw-bold">← Kembali</a>
            </div>
            <div class="card-body">
                
                {{-- Menampilkan pesan error validasi input jika ada --}}
                @if ($errors->any())
                    <div class="alert alert-danger py-2 mb-3">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form action otomatis mengarah ke fungsi store() UserController --}}
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <!-- Input Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Ahmad Fauzi" required>
                    </div>

                    <!-- Input Email Login -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Alamat Email (Untuk Login)</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="Contoh: ahmad@mail.com" required>
                    </div>

                    <!-- Input Password (Teks Biasa) -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password (Plain Text)</label>
                        <input type="text" name="password" id="password" class="form-control" value="{{ old('password') }}" placeholder="Masukkan password minimal 4 karakter" required>
                        <div class="form-text text-muted">Password disimpan langsung sebagai teks biasa untuk mempermudah uji coba.</div>
                    </div>

                    <!-- Pilihan Hak Akses / Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Hak Akses / Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">-- Pilih Role Akses --</option>
                            <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success fw-bold">Simpan Data Pengguna</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
