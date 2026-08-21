@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0 fw-bold">Menu Validasi Pengajuan PKL Siswa</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0 text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Tempat PKL Yang Diusulkan</th>
                    <th>Alamat Instansi</th>
                    <th>Aksi Validasi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Variabel $daftarPengajuan ini diambil dari fungsi index() PemetaanPklController --}}
                @forelse($daftarPengajuan as $index => $pengajuan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <!-- Menampilkan Nama Pengguna dari tabel users -->
                        <td class="text-start">{{ $pengajuan->siswa->nama }}</td>
                        <!-- Menampilkan Nama Perusahaan dari tabel tempat_pkl -->
                        <td class="text-start"><strong>{{ $pengajuan->tempatPkl->nama_perusahaan }}</strong></td>
                        <td class="text-start text-muted" style="max-width: 300px;">{{ $pengajuan->tempatPkl->alamat }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                
                                <!-- TOMBOL DISETUJUI (Sesuai Poin 2.5 Dokumen: Masuk ke Pemetaan Final) -->
                                <form action="{{ route('pemetaan-pkl.update', $pengajuan->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="btn btn-success btn-smfw-bold">✓ Setujui</button>
                                </form>

                                <!-- TOMBOL DITOLAK (Sesuai Poin 2.5 Dokumen: Siswa bisa ajukan ulang jika limit belum habis) -->
                                <form action="{{ route('pemetaan-pkl.update', $pengajuan->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold">✕ Tolak</button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted p-4">Tidak ada usulan pengajuan PKL yang berstatus pending saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
