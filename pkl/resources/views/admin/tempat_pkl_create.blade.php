@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Form Tambah Tempat PKL Baru</h5>
                <a href="{{ route('tempat-pkl.index') }}" class="btn btn-light btn-sm fw-bold">← Kembali</a>
            </div>
            <div class="card-body">
                
                {{-- Menampilkan pesan error validasi input jika ada --}}
                @if ($errors->any())
                    <div class="alert alert-danger py-2 mb-3">
                        <ul class="mb-0 fs-7">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form action otomatis mengarah ke fungsi store() TempatPklController --}}
                <form action="{{ route('tempat-pkl.store') }}" method="POST">
                    @csrf

                    <!-- Input Nama Perusahaan -->
                    <div class="mb-3">
                        <label for="nama_perusahaan" class="form-label fw-bold">Nama Perusahaan / Instansi</label>
                        <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan') }}" placeholder="Contoh: PT. Krakatau Steel" required>
                    </div>

                    <!-- Input Alamat -->
                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control" placeholder="Masukkan alamat lengkap instansi..." required>{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Input Maksimal Kuota -->
                    <div class="mb-3">
                        <label for="kuota" class="form-label fw-bold">Maksimal Kuota Tampung (Siswa)</label>
                        <input type="number" name="kuota" id="kuota" class="form-control" value="{{ old('kuota') }}" min="1" placeholder="Contoh: 5" required>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success fw-bold">Simpan Instansi</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
