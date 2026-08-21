@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Form Ubah Data Pengguna</h5>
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

                {{-- Form action mengarah ke fungsi update() UserController --}}
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib menggunakan method PUT untuk proses update data di Laravel --}}

                    <!-- Input Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                    </div>

                    <!-- Input Email Login -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <!-- Input Password (Opsional) -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password Baru (Plain Text)</label>
                        <input type="text" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                        <div class="form-text text-muted">Hanya isi kolom ini jika Anda ingin mengganti kata sandi pengguna dengan teks biasa yang baru.</div>
                    </div>

                    <!-- Pilihan Hak Akses / Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-bold">Hak Akses / Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-warning fw-bold">Perbarui Data Pengguna</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
