<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function buktiPendaftaran()
    {
        $pendaftar = Pendaftar::with(['dataSiswa', 'dataOrtu', 'asalSekolah', 'jurusan', 'gelombang', 'wilayah'])
                             ->where('user_id', auth()->id())
                             ->first();
        
        if (!$pendaftar || !in_array($pendaftar->status, ['DITERIMA', 'SELESAI'])) {
            return redirect()->back()->with('error', 'Bukti pendaftaran belum dapat didownload.');
        }
        
        $pdf = PDF::loadView('exports.bukti_pendaftaran', compact('pendaftar'));
        return $pdf->download('bukti_pendaftaran_' . $pendaftar->no_pendaftaran . '.pdf');
    }
    
    public function laporanKeuangan()
    {
        // Clear any potential cache
        DB::statement('SET SESSION query_cache_type = OFF');
        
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
        
        $pdf = PDF::loadView('exports.laporan_keuangan', compact('rekapGelombang', 'rekapJurusan', 'rekapPeriode', 'totalKeseluruhan'));
        return $pdf->download('laporan_keuangan_' . date('Y-m-d_H-i-s') . '.pdf');
    }
    
    public function dashboardKepsek()
    {
        // Clear any potential cache
        DB::statement('SET SESSION query_cache_type = OFF');
        
        $stats = [
            'total_pendaftar' => Pendaftar::count(),
            'selesai' => Pendaftar::where('status', 'SELESAI')->count(),
            'total_pembayaran' => Pembayaran::where('status_pembayaran', 'TERBAYAR')->sum('nominal'),
            'total_kuota' => \App\Models\Jurusan::sum('kuota'),
            'rasio_kuota' => Pendaftar::count() > 0 && \App\Models\Jurusan::sum('kuota') > 0 ? round((Pendaftar::count() / \App\Models\Jurusan::sum('kuota')) * 100, 1) : 0
        ];
        
        // Tren Harian (7 hari terakhir)
        $trenHarian = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $jumlah = Pendaftar::whereDate('created_at', $tanggal)->count();
            $trenHarian[] = [
                'tanggal' => now()->subDays($i)->format('d/m'),
                'jumlah' => $jumlah
            ];
        }
        
        // Komposisi Wilayah
        $komposisiWilayah = \DB::table('pendaftar')
            ->join('wilayah', 'pendaftar.wilayah_id', '=', 'wilayah.id')
            ->select('wilayah.kabupaten', 'wilayah.kecamatan', \DB::raw('count(*) as jumlah'))
            ->groupBy('wilayah.id', 'wilayah.kabupaten', 'wilayah.kecamatan')
            ->orderBy('jumlah', 'desc')
            ->limit(5)
            ->get();
        
        $pendaftarPerJurusan = Pendaftar::join('jurusan', 'pendaftar.jurusan_id', '=', 'jurusan.id')
                                       ->leftJoin('pembayaran', 'pendaftar.id', '=', 'pembayaran.pendaftar_id')
                                       ->selectRaw('jurusan.nama as jurusan, COUNT(pendaftar.id) as jumlah, SUM(CASE WHEN pembayaran.status_pembayaran = "TERBAYAR" THEN pembayaran.nominal ELSE 0 END) as total_pembayaran')
                                       ->groupBy('jurusan.id', 'jurusan.nama')
                                       ->orderBy('jumlah', 'desc')
                                       ->get();
        
        $stats['tren_harian'] = $trenHarian;
        $stats['komposisi_wilayah'] = $komposisiWilayah;
        
        $pdf = PDF::loadView('exports.dashboard_kepsek', compact('stats', 'pendaftarPerJurusan'));
        return $pdf->download('laporan_dashboard_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}