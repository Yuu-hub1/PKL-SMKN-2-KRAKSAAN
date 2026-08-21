@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Master Data Tempat PKL</h5>
        <a href="{{ route('tempat-pkl.create') }}" class="btn btn-primary btn-sm">Tambah Instansi Baru</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0 text-center">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perusahaan / Instansi</th>
                    <th>Alamat</th>
                    <th>Maksimal Kuota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarTempatPkl as $index => $tempat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start"><strong>{{ $tempat->nama_perusahaan }}</strong></td>
                        <td class="text-start">{{ $tempat->alamat }}</td>
                        <td><span class="badge bg-info text-dark">{{ $tempat->kuota }} Siswa</span></td>
                        <td>
                            <a href="{{ route('tempat-pkl.edit', $tempat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('tempat-pkl.destroy', $tempat->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus instansi ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted p-4">Belum ada data tempat PKL di sistem.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
