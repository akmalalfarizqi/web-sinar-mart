<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = Pengguna::where('username', $request->username)
            ->where('aktif', 1)
            ->first();

        if (!$user || !hash_equals((string) $user->password_hash, hash('sha256', $request->password))) {
            return back()
                ->withErrors(['login' => 'Username atau password salah.'])
                ->withInput($request->only('username'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->peran) {
            'pemilik'      => redirect()->route('pemilik.dashboard'),
            'admin_gudang' => redirect()->route('gudang.barang.index'),
            'kasir'        => redirect()->route('kasir.transaksi.index'),
            'pemasok'      => redirect()->route('pemasok.pesanan.index'),
            default        => redirect('/'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
