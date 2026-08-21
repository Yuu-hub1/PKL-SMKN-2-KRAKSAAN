@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0 fw-bold">Monitoring / Pantauan Pengajuan PKL Siswa</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0 text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Email</th>
                    <th>Lokasi PKL Yang Diajukan</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($semuaPengajuan as $index => $pengajuan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $pengajuan->siswa->nama }}</td>
                        <td class="text-start text-muted">{{ $pengajuan->siswa->email }}</td>
                        <td class="text-start"><strong>{{ $pengajuan->tempatPkl->nama_perusahaan }}</strong></td>
                        <td>{{ $pengajuan->created_at->format('d M Y - H:i') }} WIB</td>
                        <td>
                            <span class="badge bg-{{ $pengajuan->status == 'disetujui' ? 'success' : ($pengajuan->status == 'ditolak' ? 'danger' : 'warning') }} py-2 px-3 fs-7">
                                {{ ucfirst($pengajuan->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted p-4">Belum ada data pengajuan dari siswa mana pun di dalam sistem.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
