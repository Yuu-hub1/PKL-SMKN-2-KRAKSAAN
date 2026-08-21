<?php

namespace App\Http\Controllers;

use App\Models\TempatPkl;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;

class TempatPklController extends Controller
{
    /**
     * Menampilkan daftar semua tempat PKL.
     */
    public function index()
    {
        $daftarTempatPkl = TempatPkl::all();
        
        return view('admin.tempat_pkl_index', compact('daftarTempatPkl'));
    }

    /**
     * Menampilkan form untuk menambah tempat PKL baru.
     */
    public function create()
    {
        return view('admin.tempat_pkl_create');
    }

    /**
     * Menyimpan data tempat PKL baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input sesuai spesifikasi skema database di dokumen
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'alamat'          => 'required|string',
            'kuota'           => 'required|integer|min:1',
        ]);

        // Simpan ke tabel tempat_pkl
        TempatPkl::create([
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat'          => $request->alamat,
            'kuota'           => $request->kuota,
        ]);

        return redirect()->route('tempat-pkl.index')->with('success', 'Tempat PKL baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail informasi satu tempat PKL.
     */
    public function show($id)
    {
        $tempatPkl = TempatPkl::findOrFail($id);
        
        return view('admin.tempat_pkl_show', compact('tempatPkl'));
    }

    /**
     * Menampilkan form untuk mengubah (edit) data tempat PKL.
     */
    public function edit($id)
    {
        $tempatPkl = TempatPkl::findOrFail($id);
        
        return view('admin.tempat_pkl_edit', compact('tempatPkl'));
    }

    /**
     * Memperbarui data tempat PKL di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'alamat'          => 'required|string',
            'kuota'           => 'required|integer|min:1',
        ]);

        $tempatPkl = TempatPkl::findOrFail($id);
        
        $tempatPkl->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat'          => $request->alamat,
            'kuota'           => $request->kuota,
        ]);

        return redirect()->route('tempat-pkl.index')->with('success', 'Data tempat PKL berhasil diperbarui.');
    }

    /**
     * Menghapus data tempat PKL dari database.
     */
    public function destroy($id)
    {
        $tempatPkl = TempatPkl::findOrFail($id);
        $tempatPkl->delete();

        return redirect()->route('tempat-pkl.index')->with('success', 'Tempat PKL berhasil dihapus.');
    }
    /**
     * Menampilkan seluruh rekapan data pengajuan siswa untuk dipantau oleh Admin.
     */
    public function pantauPengajuan()
    {
        // Mengambil semua data pengajuan beserta informasi siswa dan tempat PKL-nya
        $semuaPengajuan = PengajuanPkl::with(['siswa', 'tempatPkl'])
                            ->latest()
                            ->get();

        return view('admin.pantau_pengajuan', compact('semuaPengajuan'));
    }
    /**
 * Menampilkan laporan pemetaan final yang siap dicetak oleh Admin.
 */
public function cetakPemetaan()
{
    // Mengambil data pemetaan final beserta relasi siswa, guru, dan tempat PKL
    $daftarPemetaan = \App\Models\PemetaanPkl::with(['siswa', 'guru', 'tempatPkl'])->get();

    return view('admin.cetak_pemetaan', compact('daftarPemetaan'));
}
}
