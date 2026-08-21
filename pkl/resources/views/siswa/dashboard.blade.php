@extends('layouts.app')

@section('content')
    {{-- TAMBAHKAN KODE INI UNTUK MENAMPILKAN ERROR YANG TERSEMBUNYI --}}
    @if ($errors->any())
        <div class="alert alert-danger py-2 mb-3">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card bg-white p-4 shadow-sm">
            <h4>Dashboard Siswa</h4>
            <p class="mb-0">Sisa Kuota Pengajuan Mandiri Anda: <strong class="text-danger">{{ $sisaKuota }}</strong> / 3 kali.</p>
        </div>
    </div>

    <!-- Form Pengajuan Tempat PKL -->
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Form Pengajuan PKL</div>
            <div class="card-body">
                @if($sisaKuota > 0)
                    {{-- PASTIKAN ACTION FORM MENGARAH KE ROUTE DENGAN METHOD POST --}}
                    <form action="{{ route('pengajuan-pkl.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Pilih Tempat PKL</label>
                            <select name="tempat_pkl_id" class="form-select" required>
        <option value="">-- Pilih Perusahaan --</option>
        @foreach($daftarTempatPkl as $tempat)
            <option value="{{ $tempat->id }}">{{ $tempat->nama_perusahaan }} (Kuota: {{ $tempat->kuota }})</option>
        @endforeach
    </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Kirim Usulan</button>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">Batas maksimal 3 kali pengajuan Anda telah habis.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pengajuan -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Riwayat Usulan Anda</div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0 text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatPengajuan as $index => $data)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $data->tempatPkl->nama_perusahaan }}</td>
                                <td>
                                    <span class="badge bg-{{ $data->status == 'disetujui' ? 'success' : ($data->status == 'ditolak' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($data->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted p-4">Belum ada riwayat pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection {{-- Pastikan ini @endsection --}}
