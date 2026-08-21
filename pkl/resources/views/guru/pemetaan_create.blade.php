@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Form Plotting Manual (Paksa)</h5>
                <a href="{{ route('pemetaan-pkl.index') }}" class="btn btn-light btn-sm fw-bold">← Kembali</a>
            </div>
            <div class="card-body">
                
                {{-- Menampilkan notifikasi error jika siswa sudah dipetakan --}}
                @if (session('error'))
                    <div class="alert alert-danger py-2 mb-3">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('pemetaan-pkl.store') }}" method="POST">
                    @csrf

                    <!-- Pilihan Siswa -->
                    <div class="mb-3">
                        <label for="siswa_id" class="form-label fw-bold">Pilih Siswa</label>
                        <select name="siswa_id" id="siswa_id" class="form-select" required>
                            <option value="">-- Pilih Nama Siswa --</option>
                            @foreach($daftarSiswa as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->nama }} ({{ $siswa->email }})</option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted">Gunakan fitur ini untuk siswa yang telat atau kuota usulannya sudah habis 3 kali.</div>
                    </div>

                    <!-- Pilihan Tempat PKL -->
                    <div class="mb-3">
                        <label for="tempat_pkl_id" class="form-label fw-bold">Penempatan Lokasi PKL Final</label>
                        <select name="tempat_pkl_id" id="tempat_pkl_id" class="form-select" required>
                            <option value="">-- Pilih Perusahaan / Instansi --</option>
                            @foreach($daftarTempatPkl as $tempat)
                                <option value="{{ $tempat->id }}">{{ $tempat->nama_perusahaan }} (Sisa Kuota: {{ $tempat->kuota }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success fw-bold">Simpan Pemetaan Final</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
