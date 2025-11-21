<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Jurusan;
use App\Models\Wilayah;
use App\Models\Gelombang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepsekController extends Controller
{
    public function index()
    {
        // KPI Data
        $totalPendaftar = Pendaftar::count();
        $totalKuota = Jurusan::sum('kuota');
        $diterima = Pendaftar::where('status', 'SELESAI')->count();
        $rasioDiterima = $totalPendaftar > 0 ? round(($diterima / $totalPendaftar) * 100, 1) : 0;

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

        // Komposisi Asal Sekolah/Wilayah
        $komposisiWilayah = collect();
        if ($totalPendaftar > 0) {
            $komposisiWilayah = DB::table('pendaftar')
                ->join('wilayah', 'pendaftar.wilayah_id', '=', 'wilayah.id')
                ->select('wilayah.kabupaten', 'wilayah.kecamatan', DB::raw('count(*) as jumlah'))
                ->groupBy('wilayah.id', 'wilayah.kabupaten', 'wilayah.kecamatan')
                ->orderBy('jumlah', 'desc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    $item->nama_wilayah = $item->kecamatan . ', ' . $item->kabupaten;
                    return $item;
                });
        }

        // Data untuk grafik jurusan
        $dataJurusan = collect();
        if ($totalPendaftar > 0) {
            $dataJurusan = DB::table('pendaftar')
                ->join('jurusan', 'pendaftar.jurusan_id', '=', 'jurusan.id')
                ->select('jurusan.nama', DB::raw('count(*) as jumlah'), 'jurusan.kuota')
                ->groupBy('jurusan.id', 'jurusan.nama', 'jurusan.kuota')
                ->get()
                ->map(function($item) {
                    $item->nama_jurusan = $item->nama;
                    return $item;
                });
        } else {
            // Jika tidak ada pendaftar, ambil semua jurusan dengan jumlah 0
            $dataJurusan = Jurusan::select('nama', 'kuota')
                ->get()
                ->map(function($item) {
                    $item->nama_jurusan = $item->nama;
                    $item->jumlah = 0;
                    return $item;
                });
        }

        $stats = [
            'total_pendaftar' => $totalPendaftar,
            'total_kuota' => $totalKuota,
            'diterima' => $diterima,
            'rasio_diterima' => $rasioDiterima,
            'tren_harian' => $trenHarian,
            'komposisi_wilayah' => $komposisiWilayah,
            'data_jurusan' => $dataJurusan,
            'rasio_kuota' => $totalKuota > 0 ? round(($totalPendaftar / $totalKuota) * 100, 1) : 0
        ];

        return view('kepsek.dashboard', compact('stats'));
    }
}