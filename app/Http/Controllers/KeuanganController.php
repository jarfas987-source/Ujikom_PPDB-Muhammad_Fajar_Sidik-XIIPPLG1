<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class KeuanganController extends Controller
{
    public function index()
    {
        $stats = [
            'total_pembayaran' => Pembayaran::where('status_pembayaran', 'TERBAYAR')->sum('nominal'),
            'menunggu_pembayaran' => Pembayaran::where('status_pembayaran', 'PENDING')->count(),
            'terbayar' => Pembayaran::where('status_pembayaran', 'TERBAYAR')->count(),
            'perbaikan' => Pembayaran::where('status_pembayaran', 'PERBAIKAN')->count(),
            'selesai' => Pendaftar::where('status', 'SELESAI')->count(),
        ];
        
        return view('keuangan.dashboard', compact('stats'));
    }

    public function verifikasi(Request $request = null)
    {
        $query = Pembayaran::with(['pendaftar.dataSiswa', 'pendaftar.gelombang', 'pendaftar.jurusan', 'pendaftar.wilayah']);
        
        // Filter berdasarkan jurusan
        if ($request && $request->filled('jurusan_id')) {
            $query->whereHas('pendaftar', function($q) use ($request) {
                $q->where('jurusan_id', $request->jurusan_id);
            });
        }
        
        // Filter berdasarkan gelombang
        if ($request && $request->filled('gelombang_id')) {
            $query->whereHas('pendaftar', function($q) use ($request) {
                $q->where('gelombang_id', $request->gelombang_id);
            });
        }
        
        // Filter berdasarkan wilayah
        if ($request && $request->filled('wilayah_id')) {
            $query->whereHas('pendaftar', function($q) use ($request) {
                $q->where('wilayah_id', $request->wilayah_id);
            });
        }
        
        // Filter berdasarkan status pembayaran
        if ($request && $request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }
        
        $pembayaran = $query->orderBy('created_at', 'desc')->get();
        
        // Data untuk filter
        $jurusan = \App\Models\Jurusan::all();
        $gelombang = \App\Models\Gelombang::all();
        $wilayah = \App\Models\Wilayah::all();
        
        return view('keuangan.verifikasi', compact('pembayaran', 'jurusan', 'gelombang', 'wilayah'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:TERBAYAR,PERBAIKAN',
            'catatan_keuangan' => 'required_if:status_pembayaran,PERBAIKAN|nullable|string'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        
        $pembayaran->update([
            'status_pembayaran' => $request->status_pembayaran,
            'catatan_keuangan' => $request->catatan_keuangan,
            'user_verifikasi_keuangan' => auth()->id(),
            'tgl_verifikasi_keuangan' => now()
        ]);

        // Update status pendaftar berdasarkan status pembayaran
        if ($request->status_pembayaran === 'TERBAYAR') {
            $pembayaran->pendaftar->update(['status' => 'SELESAI']);
            $this->kirimEmailPembayaranSelesai($pembayaran->pendaftar);
        } elseif ($request->status_pembayaran === 'PERBAIKAN') {
            $pembayaran->pendaftar->update(['status' => 'PERBAIKAN BAYAR']);
            $this->kirimEmailPembayaranPerbaikan($pembayaran->pendaftar, $request->catatan_keuangan);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diupdate');
    }

    public function rekap()
    {
        // Rekap per Gelombang
        $rekapGelombang = Pembayaran::join('pendaftar', 'pembayaran.pendaftar_id', '=', 'pendaftar.id')
                                   ->join('gelombang', 'pendaftar.gelombang_id', '=', 'gelombang.id')
                                   ->where('pembayaran.status_pembayaran', 'TERBAYAR')
                                   ->selectRaw('gelombang.nama as gelombang, gelombang.tahun, COUNT(*) as jumlah, SUM(pembayaran.nominal) as total')
                                   ->groupBy('gelombang.id', 'gelombang.nama', 'gelombang.tahun')
                                   ->orderBy('gelombang.tahun', 'desc')
                                   ->get();

        // Rekap per Jurusan
        $rekapJurusan = Pembayaran::join('pendaftar', 'pembayaran.pendaftar_id', '=', 'pendaftar.id')
                                  ->join('jurusan', 'pendaftar.jurusan_id', '=', 'jurusan.id')
                                  ->where('pembayaran.status_pembayaran', 'TERBAYAR')
                                  ->selectRaw('jurusan.nama as jurusan, jurusan.kode, COUNT(*) as jumlah, SUM(pembayaran.nominal) as total')
                                  ->groupBy('jurusan.id', 'jurusan.nama', 'jurusan.kode')
                                  ->orderBy('total', 'desc')
                                  ->get();

        // Rekap per Periode (Bulan)
        $rekapPeriode = Pembayaran::where('status_pembayaran', 'TERBAYAR')
                                  ->selectRaw('YEAR(created_at) as tahun, MONTH(created_at) as bulan, COUNT(*) as jumlah, SUM(nominal) as total')
                                  ->groupBy('tahun', 'bulan')
                                  ->orderBy('tahun', 'desc')
                                  ->orderBy('bulan', 'desc')
                                  ->get();
        
        $totalKeseluruhan = Pembayaran::where('status_pembayaran', 'TERBAYAR')->sum('nominal');
        
        return view('keuangan.rekap', compact('rekapGelombang', 'rekapJurusan', 'rekapPeriode', 'totalKeseluruhan'));
    }
    
    private function kirimEmailPembayaranSelesai($pendaftar)
    {
        try {
            $data = [
                'nama' => $pendaftar->dataSiswa->nama ?? 'Calon Siswa',
                'noPendaftaran' => $pendaftar->no_pendaftaran,
                'jurusan' => $pendaftar->jurusan->nama ?? 'N/A'
            ];
            
            Mail::send('emails.pembayaran_selesai', $data, function($message) use ($pendaftar) {
                $message->to($pendaftar->user->email)
                        ->subject('Pembayaran Selesai! - SMK Bakti Nusantara 666');
            });
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email pembayaran selesai: ' . $e->getMessage());
        }
    }
    
    private function kirimEmailPembayaranPerbaikan($pendaftar, $catatan)
    {
        try {
            $data = [
                'nama' => $pendaftar->dataSiswa->nama ?? 'Calon Siswa',
                'noPendaftaran' => $pendaftar->no_pendaftaran,
                'jurusan' => $pendaftar->jurusan->nama ?? 'N/A',
                'catatan' => $catatan
            ];
            
            Mail::send('emails.pembayaran_perbaikan', $data, function($message) use ($pendaftar) {
                $message->to($pendaftar->user->email)
                        ->subject('Perbaikan Pembayaran Diperlukan - SMK Bakti Nusantara 666');
            });
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email pembayaran perbaikan: ' . $e->getMessage());
        }
    }
}