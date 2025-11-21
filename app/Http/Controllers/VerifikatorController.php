<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VerifikatorController extends Controller
{
    public function index()
    {
        $stats = [
            'pending' => Pendaftar::where('status', 'SUBMIT')->count(),
            'approved' => Pendaftar::where('status', 'DITERIMA')->count(),
            'rejected' => Pendaftar::where('status', 'DITOLAK')->count(),
            'revision' => Pendaftar::where('status', 'PERBAIKAN')->count(),
            'selesai' => Pendaftar::where('status', 'SELESAI')->count(),
        ];
        
        return view('verifikator.dashboard', compact('stats'));
    }

    public function verifikasiData(Request $request = null)
    {
        $query = Pendaftar::with(['dataSiswa', 'jurusan', 'gelombang', 'wilayah', 'berkas']);
        
        // Filter berdasarkan jurusan
        if ($request && $request->filled('jurusan_id')) {
            $query->where('jurusan_id', $request->jurusan_id);
        }
        
        // Filter berdasarkan gelombang
        if ($request && $request->filled('gelombang_id')) {
            $query->where('gelombang_id', $request->gelombang_id);
        }
        
        // Filter berdasarkan wilayah
        if ($request && $request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }
        
        $pendaftar = $query->get();
        
        // Data untuk filter
        $jurusan = \App\Models\Jurusan::all();
        $gelombang = \App\Models\Gelombang::all();
        $wilayah = \App\Models\Wilayah::all();
        
        return view('verifikator.data', compact('pendaftar', 'jurusan', 'gelombang', 'wilayah'));
    }

    public function detail($id)
    {
        $pendaftar = Pendaftar::with(['dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang', 'berkas'])
                             ->findOrFail($id);
        
        return view('verifikator.detail', compact('pendaftar'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:DITERIMA,DITOLAK,PERBAIKAN',
            'catatan' => 'required_if:status,PERBAIKAN|nullable|string'
        ]);

        $pendaftar = Pendaftar::findOrFail($id);
        
        $updateData = [
            'status' => $request->status,
            'user_verifikasi_adm' => auth()->id(),
            'tgl_verifikasi_adm' => now()
        ];
        
        // Hanya simpan catatan jika status PERBAIKAN
        if ($request->status === 'PERBAIKAN') {
            $updateData['catatan_verifikasi'] = $request->catatan;
        } else {
            $updateData['catatan_verifikasi'] = null;
        }
        
        $pendaftar->update($updateData);
        
        // Kirim email berdasarkan status
        switch ($request->status) {
            case 'DITERIMA':
                $this->kirimEmailDiterima($pendaftar);
                break;
            case 'DITOLAK':
                $this->kirimEmailDitolak($pendaftar);
                break;
            case 'PERBAIKAN':
                $this->kirimEmailPerbaikan($pendaftar, $request->catatan);
                break;
        }

        return redirect()->back()->with('success', 'Status berhasil diupdate');
    }

    public function verifikasiBerkas(Request $request, $id)
    {
        $request->validate([
            'valid' => 'required|boolean',
            'catatan' => 'nullable|string'
        ]);

        $berkas = \App\Models\PendaftarBerkas::findOrFail($id);
        
        $berkas->update([
            'valid' => $request->valid,
            'catatan' => $request->catatan
        ]);

        return response()->json(['success' => true, 'message' => 'Status berkas berhasil diupdate']);
    }

    public function verifikasiBerkasPage(Request $request = null)
    {
        $query = \App\Models\PendaftarBerkas::with(['pendaftar.dataSiswa', 'pendaftar.jurusan']);
        
        // Filter berdasarkan jenis berkas
        if ($request && $request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        
        // Filter berdasarkan status valid
        if ($request && $request->filled('valid')) {
            $query->where('valid', $request->valid);
        }
        
        $berkas = $query->orderBy('created_at', 'desc')->get();
        
        // Data untuk filter
        $jenisBerkas = \App\Models\PendaftarBerkas::select('jenis')->distinct()->pluck('jenis');
        
        return view('verifikator.berkas', compact('berkas', 'jenisBerkas'));
    }
    
    private function kirimEmailDiterima($pendaftar)
    {
        try {
            $data = [
                'nama' => $pendaftar->dataSiswa->nama ?? 'Calon Siswa',
                'noPendaftaran' => $pendaftar->no_pendaftaran,
                'jurusan' => $pendaftar->jurusan->nama ?? 'N/A'
            ];
            
            Mail::send('emails.pendaftar_diterima', $data, function($message) use ($pendaftar) {
                $message->to($pendaftar->user->email)
                        ->subject('Selamat! Anda Diterima di SMK Bakti Nusantara 666');
            });
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email diterima: ' . $e->getMessage());
        }
    }
    
    private function kirimEmailDitolak($pendaftar)
    {
        try {
            $data = [
                'nama' => $pendaftar->dataSiswa->nama ?? 'Calon Siswa',
                'noPendaftaran' => $pendaftar->no_pendaftaran,
                'jurusan' => $pendaftar->jurusan->nama ?? 'N/A'
            ];
            
            Mail::send('emails.pendaftar_ditolak', $data, function($message) use ($pendaftar) {
                $message->to($pendaftar->user->email)
                        ->subject('Pemberitahuan Status Pendaftaran - SMK Bakti Nusantara 666');
            });
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email ditolak: ' . $e->getMessage());
        }
    }
    
    private function kirimEmailPerbaikan($pendaftar, $catatan)
    {
        try {
            $data = [
                'nama' => $pendaftar->dataSiswa->nama ?? 'Calon Siswa',
                'noPendaftaran' => $pendaftar->no_pendaftaran,
                'jurusan' => $pendaftar->jurusan->nama ?? 'N/A',
                'catatan' => $catatan
            ];
            
            Mail::send('emails.pendaftar_perbaikan', $data, function($message) use ($pendaftar) {
                $message->to($pendaftar->user->email)
                        ->subject('Permintaan Perbaikan Data - SMK Bakti Nusantara 666');
            });
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email perbaikan: ' . $e->getMessage());
        }
    }
}