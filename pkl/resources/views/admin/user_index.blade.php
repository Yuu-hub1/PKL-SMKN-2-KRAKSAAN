@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Master Data Pengguna (User)</h5>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Tambah User Baru</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0 text-center align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Email Login</th>
                    <th>Password (Plain)</th>
                    <th>Hak Akses / Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarUser as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $user->nama }}</td>
                        <td class="text-start">{{ $user->email }}</td>
                        <td><code class="text-dark">{{ $user->password }}</code></td>
                        <td>
                            <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'guru' ? 'success' : 'info text-dark') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted p-4">Belum ada data user di sistem.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
