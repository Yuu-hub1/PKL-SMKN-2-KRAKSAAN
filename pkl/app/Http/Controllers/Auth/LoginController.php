<?php

namespace App\Http\Controllers\Auth; 

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses request login dari user.
     */
    public function login(Request $request)
{
    // 1. Validasi input email dan password dari form
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Cari user di database yang email DAN password-nya COCOK dalam bentuk TEKS BIASA (Plain Text)
    $user = \App\Models\User::where('email', $request->email)
                            ->where('password', $request->password) // Mencocokkan teks langsung
                            ->first();

    // 3. Jika user ditemukan
    if ($user) {
        // Loginkan user secara manual ke dalam sistem session Laravel
        Auth::login($user);
        $request->session()->regenerate();

        // 4. Arahkan halaman berdasarkan Role Akses sesuai spesifikasi dokumen
        if ($user->role === 'admin') {
            return redirect()->route('tempat-pkl.index');
        } elseif ($user->role === 'guru') {
            return redirect()->route('pemetaan-pkl.index');
        } elseif ($user->role === 'siswa') {
            return redirect()->route('pengajuan-pkl.index');
        }
    }

    // Jika tidak cocok, kembalikan dengan pesan error
    return back()->withErrors([
        'email' => 'Email atau password teks biasa yang Anda masukkan salah.',
    ])->onlyInput('email');
}


    /**
     * Memproses logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
