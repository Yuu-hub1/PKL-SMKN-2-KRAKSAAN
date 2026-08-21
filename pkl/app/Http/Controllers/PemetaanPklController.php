<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPkl;
use App\Models\PemetaanPkl;
use App\Models\TempatPkl;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemetaanPklController extends Controller
{
    /**
     * Menampilkan daftar semua pemetaan final yang sudah disetujui.
     */
    public function index()
    {
        // Mengambil usulan siswa yang masih pending sesuai Poin 2.4 dokumen panduan
        $daftarPengajuan = PengajuanPkl::with(['siswa', 'tempatPkl'])
                            ->where('status', 'pending')
                            ->get();

        return view('guru.validasi', compact('daftarPengajuan'));
    }


    /**
     * Menampilkan form untuk plotting manual (plotting paksa oleh Guru).
     */
    public function create()
    {
        // Mengambil siswa yang role-nya 'siswa' untuk dipilih secara manual
        $daftarSiswa = User::where('role', 'siswa')->get();
        
        // Mengambil semua tempat PKL yang tersedia
        $daftarTempatPkl = TempatPkl::all();

        return view('guru.pemetaan_create', compact('daftarSiswa', 'daftarTempatPkl'));
    }

    /**
     * Menyimpan hasil plotting manual yang dilakukan oleh Guru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'tempat_pkls_id' => 'required|exists:tempat_pkls,id',
        ]);

        // Cek apakah siswa ini sudah dipetakan sebelumnya agar tidak ganda
        $sudahDipetakan = PemetaanPkl::where('siswa_id', $request->siswa_id)->exists();
        if ($sudahDipetakan) {
            return redirect()->back()->with('error', 'Siswa tersebut sudah memiliki pemetaan final.');
        }

        // Simpan ke tabel pemetaan_pkl (Plotting Paksa)
        PemetaanPkl::create([
            'siswa_id' => $request->siswa_id,
            'guru_id' => Auth::id(),
            'tempat_pkls_id' => $request->tempat_pkls_id,
            'tahun_ajaran' => '2026/2027',
        ]);

        return redirect()->route('pemetaan-pkl.index')->with('success', 'Siswa berhasil dipetakan secara manual.');
    }

    /**
     * Menampilkan detail dari satu data pemetaan tertentu.
     */
    public function show($id)
    {
        $pemetaan = PemetaanPkl::with(['siswa', 'guru', 'tempatPkl'])->findOrFail($id);

        return view('guru.pemetaan_show', compact('pemetaan'));
    }

    /**
     * Menampilkan form untuk mengedit data pemetaan final.
     */
    public function edit($id)
    {
        $pemetaan = PemetaanPkl::findOrFail($id);
        $daftarTempatPkl = TempatPkl::all();

        return view('guru.pemetaan_edit', compact('pemetaan', 'daftarTempatPkl'));
    }

    /**
     * Memperbarui data pemetaan final atau memproses validasi persetujuan pengajuan.
     */
    public function update(Request $request, $id)
    {
        // Logika 1: Jika request datang dari tombol Validasi Pengajuan (Disetujui/Ditolak)
        if ($request->has('status')) {
            $request->validate([
                'status' => 'required|in:disetujui,ditolak',
            ]);

            $pengajuan = PengajuanPkl::findOrFail($id);

            $pengajuan->update([
                'status' => $request->status,
            ]);

            if ($request->status === 'disetujui') {
                PemetaanPkl::create([
                    'siswa_id' => $pengajuan->siswa_id,
                    'guru_id' => Auth::id(),
                    'tempat_pkls_id' => $pengajuan->tempat_pkls_id,
                    'tahun_ajaran' => '2026/2027',
                ]);
                return redirect()->back()->with('success', 'Pengajuan disetujui & masuk ke Pemetaan Final.');
            }

            return redirect()->back()->with('success', 'Pengajuan tempat PKL berhasil ditolak.');
        }

        // Logika 2: Jika request datang dari form Edit Pemetaan Biasa
        $request->validate([
            'tempat_pkl_id' => 'required|exists:tempat_pkl,id',
        ]);

        $pemetaan = PemetaanPkl::findOrFail($id);
        $pemetaan->update([
            'tempat_pkl_id' => $request->tempat_pkl_id,
            'guru_id' => Auth::id(),
        ]);

        return redirect()->route('pemetaan-pkl.index')->with('success', 'Data pemetaan final berhasil diperbarui.');
    }

    /**
     * Menghapus data pemetaan final (Membatalkan pemetaan siswa).
     */
    public function destroy($id)
    {
        $pemetaan = PemetaanPkl::findOrFail($id);
        $pemetaan->delete();

        return redirect()->route('pemetaan-pkl.index')->with('success', 'Data pemetaan siswa berhasil dihapus.');
    }
}
