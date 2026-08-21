<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user/pengguna aplikasi.
     */
    public function index()
    {
        // Mengambil semua user dari database
        $daftarUser = User::all();
        
        return view('admin.user_index', compact('daftarUser'));
    }

    /**
     * Menampilkan form untuk menambah user baru.
     */
    public function create()
    {
        return view('admin.user_create');
    }

    /**
     * Menyimpan data user baru ke database (Password berupa Teks Biasa).
     */
    public function store(Request $request)
    {
        // Validasi input data sesuai skema tabel users
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:4|max:255',
            'role'     => 'required|in:admin,guru,siswa',
        ]);

        // Simpan data user baru
        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password, // Disimpan langsung sebagai teks biasa sesuai permintaan
            'role'     => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'User baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail informasi satu user (Opsional).
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user_show', compact('user'));
    }

    /**
     * Menampilkan form untuk mengedit data user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user_edit', compact('user'));
    }

    /**
     * Memperbarui data user di database.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|max:100|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,guru,siswa',
        ]);

        // Siapkan data yang akan diupdate
        $dataUpdate = [
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Jika input password diisi, ganti password lama dengan teks biasa yang baru
        if ($request->filled('password')) {
            $request->validate(['password' => 'required|string|min:4']);
            $dataUpdate['password'] = $request->password;
        }

        $user->update($dataUpdate);

        return redirect()->route('users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus user dari database.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Proteksi: Admin tidak boleh menghapus akun dirinya sendiri secara tidak sengaja
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Gagal! Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus dari sistem.');
    }
}
