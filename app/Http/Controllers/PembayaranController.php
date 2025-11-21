<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pendaftar = Pendaftar::with(['gelombang', 'jurusan', 'dataSiswa', 'pembayaran'])
                             ->where('user_id', auth()->id())
                             ->first();
        
        return view('pembayaran', compact('pendaftar'));
    }

    public function uploadBukti(Request $request)
    {
        $request->validate([
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'metode_pembayaran' => 'required|string',
            'nominal' => 'required|numeric'
        ]);

        $pendaftar = Pendaftar::where('user_id', auth()->id())->first();
        
        if (!$pendaftar) {
            return redirect()->back()->with('error', 'Data pendaftar tidak ditemukan.');
        }

        // Upload file
        $fileName = time() . '_' . $request->file('bukti_bayar')->getClientOriginalName();
        $request->file('bukti_bayar')->move(public_path('uploads/bukti_bayar'), $fileName);

        // Update atau buat data pembayaran baru
        $existingPembayaran = Pembayaran::where('pendaftar_id', $pendaftar->id)
                                       ->where('status_pembayaran', 'PERBAIKAN')
                                       ->first();
        
        if ($existingPembayaran) {
            // Update pembayaran yang sudah ada
            $existingPembayaran->update([
                'nominal' => $request->nominal,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_bayar' => $fileName,
                'status_pembayaran' => 'PENDING', // Reset ke PENDING untuk verifikasi ulang
                'catatan_keuangan' => null, // Hapus catatan lama
                'user_verifikasi_keuangan' => null,
                'tgl_verifikasi_keuangan' => null
            ]);
            
            // Reset status pendaftar kembali ke DITERIMA
            $pendaftar->update(['status' => 'DITERIMA']);
        } else {
            // Buat pembayaran baru
            Pembayaran::create([
                'pendaftar_id' => $pendaftar->id,
                'nominal' => $request->nominal,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_bayar' => $fileName,
                'status_pembayaran' => 'PENDING'
            ]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi dari tim keuangan.');
    }
}