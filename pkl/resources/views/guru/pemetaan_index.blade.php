@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Data Pemetaan Final Siswa PKL</h5>
        <a href="{{ route('pemetaan-pkl.create') }}" class="btn btn-success btn-sm">Plotting Manual Paksa</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered mb-0 text-center">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Tempat PKL Final</th>
                    <th>Guru Pembimbing</th>
                    <th>Tahun Ajaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPemetaan as $index => $pemetaan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pemetaan->siswa->nama }}</td>
                        <td><strong>{{ $pemetaan->tempatPkl->nama_perusahaan }}</strong></td>
                        <td>{{ $pemetaan->guru->nama }}</td>
                        <td>{{ $pemetaan->tahun_ajaran }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted p-4">Belum ada siswa yang dipetakan final.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
