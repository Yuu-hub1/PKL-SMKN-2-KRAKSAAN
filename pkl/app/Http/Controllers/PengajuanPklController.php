<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPkl;
use App\Models\TempatPkl; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PengajuanPklController extends Controller
{
    /**
     * Menampilkan halaman dashboard siswa beserta riwayat pengajuan dan sisa kuota.
     */
    public function index()
    {
        $siswaId = Auth::id();

        // 1. Ambil semua riwayat pengajuan milik siswa yang sedang login beserta data tempat PKL-nya
        $riwayatPengajuan = PengajuanPkl::with('tempatPkl')
                            ->where('siswa_id', $siswaId)
                            ->get();

        // 2. Hitung total pengajuan untuk cek kuota
        $totalPengajuan = $riwayatPengajuan->count();

        // 3. Hitung sisa kuota pengajuan (Maksimal 3)
        $sisaKuota = 3 - $totalPengajuan;

        // 4. Ambil daftar semua tempat PKL untuk pilihan di dalam Form inputan siswa
        $daftarTempatPkl = TempatPkl::all();

        // 5. Kirim semua data ke halaman tampilan (Blade View)
        return view('siswa.dashboard', compact('riwayatPengajuan', 'sisaKuota', 'daftarTempatPkl'));
    }

    /**
     * Menampilkan form untuk membuat pengajuan baru (jika dipisah dari halaman dashboard).
     */
    public function create()
    {
        $daftarTempatPkl = TempatPkl::all();
        return view('siswa.pengajuan_create', compact('daftarTempatPkl'));
    }

    /**
     * Menyimpan data pengajuan tempat PKL baru dari Siswa ke database.
     */
    public function store(Request $request)
    {
        $siswaId = Auth::id(); 

        // [LOGIKA DOKUMEN]: Hitung total pengajuan (baik pending maupun ditolak) milik siswa ini
        $totalPengajuan = PengajuanPkl::where('siswa_id', $siswaId)->count();

        // Batasi maksimal 3 kali pengajuan. Jika sudah 3 atau lebih, gagalkan proses.
        if ($totalPengajuan >= 3) {
            return redirect()->back()->with('error', 'Gagal! Batas kuota pengajuan Anda sudah habis (Maksimal 3 kali).');
        }

        $request->validate([
        'tempat_pkl_id' => 'required|exists:tempat_pkls,id', // 'exists:tempat_pkls,id' artinya mengecek ke tabel tempat_pkls
    ]);

    // PERBAIKAN DI SINI JUGA: Pastikan mengambil data dari $request->tempat_pkl_id
    PengajuanPkl::create([
        'siswa_id'      => $siswaId,
        'tempat_pkl_id' => $request->tempat_pkl_id,
        'status'        => 'pending',
    ]);

        return redirect()->back()->with('success', 'Pengajuan tempat PKL berhasil dikirim, silahkan tunggu validasi Guru.');
    }

    /**
     * Menampilkan informasi detail dari satu data pengajuan tertentu.
     */
    public function show($id)
    {
        $pengajuan = PengajuanPkl::with('tempatPkl')->findOrFail($id);
        return view('siswa.pengajuan_show', compact('pengajuan'));
    }

    /**
     * Menampilkan form untuk mengubah data pengajuan (jika status masih pending).
     */
    public function edit($id)
    {
        $pengajuan = PengajuanPkl::findOrFail($id);
        
        // Proteksi: Siswa hanya bisa mengedit pengajuan miliknya sendiri yang masih bertatus pending
        if ($pengajuan->siswa_id !== Auth::id() || $pengajuan->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengajuan ini tidak dapat diubah.');
        }

        $daftarTempatPkl = TempatPkl::all();
        return view('siswa.pengajuan_edit', compact('pengajuan', 'daftarTempatPkl'));
    }

    /**
     * Memperbarui data tempat PKL pilihan siswa di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tempat_pkl_id' => 'required|exists:tempat_pkl,id',
        ]);

        $pengajuan = PengajuanPkl::findOrFail($id);

        // Proteksi kepemilikan data
        if ($pengajuan->siswa_id !== Auth::id() || $pengajuan->status !== 'pending') {
            return redirect()->back()->with('error', 'Aksi tidak diizinkan.');
        }

        $pengajuan->update([
            'tempat_pkls_id' => $request->tempat_pkls_id,
        ]);

        return redirect()->route('pengajuan-pkl.index')->with('success', 'Data pengajuan berhasil diperbarui.');
    }

    /**
     * Menghapus atau membatalkan data pengajuan (jika masih pending).
     */
    public function destroy($id)
    {
        $pengajuan = PengajuanPkl::findOrFail($id);

        // Proteksi agar siswa hanya bisa menghapus data miliknya yang belum divalidasi guru
        if ($pengajuan->siswa_id !== Auth::id() || $pengajuan->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengajuan tidak dapat dibatalkan atau dihapus.');
        }

        $pengajuan->delete();

        return redirect()->route('pengajuan-pkl.index')->with('success', 'Pengajuan tempat PKL berhasil dibatalkan.');
    }
}
