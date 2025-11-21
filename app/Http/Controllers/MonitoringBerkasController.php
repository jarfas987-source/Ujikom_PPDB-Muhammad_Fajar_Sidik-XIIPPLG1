<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\PendaftarBerkas;
use Illuminate\Http\Request;

class MonitoringBerkasController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftar::with(['user', 'gelombang', 'jurusan', 'dataSiswa', 'dataOrtu', 'asalSekolah', 'berkas', 'wilayah'])
                          ->withCount('berkas');
        
        // Filter berdasarkan jurusan
        if ($request->filled('jurusan_id')) {
            $query->where('jurusan_id', $request->jurusan_id);
        }
        
        // Filter berdasarkan gelombang
        if ($request->filled('gelombang_id')) {
            $query->where('gelombang_id', $request->gelombang_id);
        }
        
        // Filter berdasarkan wilayah
        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }
        
        $pendaftar = $query->orderBy('created_at', 'desc')->get();
        
        // Data untuk filter
        $jurusan = \App\Models\Jurusan::all();
        $gelombang = \App\Models\Gelombang::all();
        $wilayah = \App\Models\Wilayah::all();
        
        return view('admin.monitoring_berkas', compact('pendaftar', 'jurusan', 'gelombang', 'wilayah'));
    }

    public function delete($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->delete();
        
        return redirect()->back()->with('success', 'Data pendaftar berhasil dihapus. Pengguna dapat mendaftar ulang.');
    }

    public function update(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        
        // Update data siswa
        if ($pendaftar->dataSiswa) {
            $pendaftar->dataSiswa->update([
                'nisn' => $request->nisn,
                'nama' => $request->nama,
                'jk' => $request->jk
            ]);
        }
        
        // Update data orang tua
        if ($pendaftar->dataOrtu) {
            $pendaftar->dataOrtu->update([
                'nama_ayah' => $request->nama_ayah,
                'nama_ibu' => $request->nama_ibu
            ]);
        }
        
        return redirect()->back()->with('success', 'Data pendaftar berhasil diupdate.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:SUBMIT,ADM_PASS,ADM_REJECT,PAID'
        ]);

        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->status = $request->status;
        
        if ($request->status === 'ADM_PASS' || $request->status === 'ADM_REJECT') {
            $pendaftar->user_verifikasi_adm = auth()->id();
            $pendaftar->tgl_verifikasi_adm = now();
        }
        
        $pendaftar->save();

        return redirect()->back()->with('success', 'Status pendaftar berhasil diubah.');
    }

    public function updateBerkasStatus(Request $request, $id)
    {
        $request->validate([
            'valid' => 'required|in:0,1',
            'catatan' => 'nullable|string|max:255'
        ]);

        $berkas = PendaftarBerkas::findOrFail($id);
        $berkas->valid = $request->valid;
        $berkas->catatan = $request->catatan ?? '';
        $berkas->save();

        return redirect()->back()->with('success', 'Status berkas berhasil diubah.');
    }
}