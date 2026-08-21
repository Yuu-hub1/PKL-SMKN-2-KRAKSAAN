<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
 public function handle(Request $request, Closure $next, ...$roles): Response
{
    // 1. Jika belum login, usir ke halaman login bawaan
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();

    // 2. Jika role pengguna cocok dengan yang diminta rute, IZINKAN MASUK
    if (in_array($user->role, $roles)) {
        return $next($request);
    }

    // 3. PENCEGAHAN LOOP: Jika mencoba masuk ke halaman yang bukan haknya,
    // kembalikan dengan paksa ke halaman dashboard utama mereka masing-masing
    if ($user->role === 'admin') {
        return redirect()->route('tempat-pkl.index')->with('error', 'Akses Ditolak!');
    } elseif ($user->role === 'guru') {
        return redirect()->route('guru.validasi')->with('error', 'Akses Ditolak!');
    } elseif ($user->role === 'siswa') {
        return redirect()->route('pengajuan-pkl.index')->with('error', 'Akses Ditolak!');
    }

    return redirect('/')->with('error', 'Akses Ditolak!');
}


}
