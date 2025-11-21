<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all');
        
        // Data untuk statistik (selalu menggunakan data keseluruhan)
        $stats = [
            'total_pengguna' => Pengguna::count(),
            'pendaftar' => Pengguna::where('role', 'pendaftar')->count(),
            'admin' => Pengguna::where('role', 'admin')->count(),
            'staff' => Pengguna::whereIn('role', ['verifikator_adm', 'Verifikator ADM', 'keuangan', 'kepsek'])->count()
        ];
        
        // Data untuk tabel (menggunakan filter)
        $query = Pengguna::orderBy('created_at', 'desc');
        
        if ($filter === 'pendaftar') {
            $query->where('role', 'pendaftar');
        } elseif ($filter === 'petugas') {
            $query->whereIn('role', ['admin', 'verifikator_adm', 'Verifikator ADM', 'keuangan', 'kepsek']);
        }
        
        $pengguna = $query->get();
        return view('admin.pengguna', compact('pengguna', 'filter', 'stats'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email',
            'hp' => 'required|string|max:20',
            'role' => 'required|in:pendaftar,admin,verifikator_adm,keuangan,kepsek',
            'password' => 'required|min:6|confirmed'
        ]);

        $pengguna = new Pengguna();
        $pengguna->nama = $request->nama;
        $pengguna->email = $request->email;
        $pengguna->hp = $request->hp;
        $pengguna->role = $request->role;
        $pengguna->password_hash = $request->password;
        $pengguna->aktif = 1;
        $pengguna->save();

        return redirect()->back()->with('success', 'Akun berhasil dibuat.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'hp' => 'required|string|max:20',
            'role' => 'required|in:pendaftar,admin,verifikator_adm,keuangan,kepsek',
            'password' => 'nullable|min:6|confirmed'
        ]);

        $pengguna = Pengguna::findOrFail($id);
        
        // Cek apakah ini admin dari seeder (email admin@smkbaknus666.sch.id)
        if ($pengguna->email === 'admin@smkbaknus666.sch.id') {
            return redirect()->back()->with('error', 'Admin utama tidak dapat diubah.');
        }
        
        $pengguna->nama = $request->nama;
        $pengguna->hp = $request->hp;
        $pengguna->role = $request->role;
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $pengguna->password_hash = $request->password;
        }
        
        $pengguna->save();

        return redirect()->back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:pendaftar,admin,verifikator_adm,keuangan,kepsek'
        ]);

        $pengguna = Pengguna::findOrFail($id);
        
        // Cek apakah ini admin dari seeder (email admin@smkbaknus666.sch.id)
        if ($pengguna->email === 'admin@smkbaknus666.sch.id') {
            return redirect()->back()->with('error', 'Role admin utama tidak dapat diubah.');
        }
        
        $pengguna->role = $request->role;
        $pengguna->save();

        return redirect()->back()->with('success', 'Role pengguna berhasil diubah.');
    }

    public function delete($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        
        // Cek apakah ini admin dari seeder
        if ($pengguna->email === 'admin@smkbaknus666.sch.id') {
            return redirect()->back()->with('error', 'Admin utama tidak dapat dihapus.');
        }
        
        // Hapus data terkait jika ada
        if ($pengguna->role === 'pendaftar') {
            // Hapus data pendaftar dan semua data terkait
            $pendaftar = \App\Models\Pendaftar::where('user_id', $pengguna->id)->first();
            if ($pendaftar) {
                $pendaftar->delete(); // Akan cascade delete semua data terkait
            }
        }
        
        $pengguna->delete();
        
        return redirect()->back()->with('success', 'Akun berhasil dihapus.');
    }
}