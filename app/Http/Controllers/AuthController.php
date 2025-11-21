<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\UserAktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email|max:120',
            'hp' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'email_verified' => 'required|in:1'
        ], [
            'email_verified.in' => 'Email harus diverifikasi terlebih dahulu'
        ]);

        Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'hp' => $request->hp,
            'password_hash' => $request->password,
            'role' => 'pendaftar',
            'aktif' => 1
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $pengguna = Pengguna::where('email', $request->email)->first();
        
        if (!$pengguna) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }
        
        if ($pengguna->aktif != 1) {
            return back()->withErrors(['email' => 'Akun tidak aktif.']);
        }
        
        if (!Hash::check($request->password, $pengguna->password_hash)) {
            return back()->withErrors(['email' => 'Password salah.']);
        }
        
        Auth::login($pengguna);
        
        // Catat log login untuk petugas
        UserAktivitasLog::catat(1, 'Login', 'Login ke sistem');
        
        switch ($pengguna->role) {
            case 'admin':
                return redirect('/admin')->with('success', 'Login berhasil!');
            case 'verifikator_adm':
            case 'Verifikator ADM':
                return redirect('/verifikator-admin')->with('success', 'Login berhasil!');
            case 'keuangan':
                return redirect('/keuangan')->with('success', 'Login berhasil!');
            case 'kepsek':
                return redirect('/kepsek')->with('success', 'Login berhasil!');
            case 'pendaftar':
                return redirect('/')->with('success', 'Login berhasil!');
            default:
                return redirect('/')->with('success', 'Login berhasil!');
        }
    }

    public function logout()
    {
        // Catat log logout untuk petugas
        UserAktivitasLog::catat(2, 'Logout', 'Logout dari sistem');
        
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login')->with('success', 'Logout berhasil!');
    }
}
