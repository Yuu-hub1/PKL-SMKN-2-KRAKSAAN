@extends('layouts.app')

@section('content')
{{-- CSS khusus agar saat dicetak printer, tombol-tombol & navbar otomatis bersih tersembunyi --}}
<style>
    @media print {
        .navbar, .btn, .no-print {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        body {
            background-color: white !important;
            padding-top: 0 !important;
        }
    }
</style>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Laporan Pemetaan Final Siswa PKL</h5>
        {{-- Tombol cetak memicu fungsi print bawaan browser --}}
        <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold">🖨️ Cetak Dokumen</button>
    </div>
    <div class="card-body">
        
        <!-- Bagian Kop Surat Resmi Sekolah (Otomatis muncul saat dicetak / ditekan tombol cetak) -->
        <div class="text-center my-3 mb-5">
            <h3 class="fw-bold mb-1">LAPORAN HASIL PEMETAAN PRAKTIK KERJA LAPANGAN (PKL)</h3>
            <h5 class="text-uppercase mb-0">SISTEM INFORMASI DIGITALISASI SMKN 2 KRAKSAAN</h5>
            <hr style="border: 2px solid black; opacity: 1;" class="mt-3">
        </div>

        <table class="table table-bordered mb-0 text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 8%">No</th>
                    <th>Nama Siswa</th>
                    <th>Lokasi Tempat PKL Final</th>
                    <th>Guru Pembimbing</th>
                    <th style="width: 15%">Tahun Ajaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPemetaan as $index => $pemetaan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $pemetaan->siswa->nama }}</td>
                        <td class="text-start"><strong>{{ $pemetaan->tempatPkl->nama_perusahaan }}</strong></td>
                        <td class="text-start">{{ $pemetaan->guru->nama }}</td>
                        <td>{{ $pemetaan->tahun_ajaran }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted p-4">Belum ada data pemetaan final siswa yang tercatat di sistem.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Kolom Tanda Tangan Kepala Sekolah / Admin (Hanya muncul saat dicetak kertas) -->
        <div class="d-none d-print-block row mt-5 pt-4">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-5">Kraksaan, {{ date('d F Y') }}<br>Mengetahui, Kepala Admin</p>
                <p class="fw-bold text-decoration-underline">( _______________________ )</p>
            </div>
        </div>

    </div>
</div>
@endsection
