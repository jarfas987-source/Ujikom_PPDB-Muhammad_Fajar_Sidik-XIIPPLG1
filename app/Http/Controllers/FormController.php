<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Wilayah;
use App\Models\Pendaftar;
use App\Models\PendaftarDataSiswa;
use App\Models\PendaftarDataOrtu;
use App\Models\PendaftarAsalSekolah;
use App\Models\PendaftarBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormController extends Controller
{
    public function index()
    {
        // Cek apakah user sudah mengisi formulir
        $existingPendaftar = Pendaftar::with(['dataSiswa', 'dataOrtu', 'asalSekolah'])
                                     ->where('user_id', auth()->id())
                                     ->first();
        
        if ($existingPendaftar && $existingPendaftar->status !== 'PERBAIKAN') {
            return view('form', ['sudahDaftar' => true]);
        }
        
        $jurusan = Jurusan::all();
        $gelombang = Gelombang::where('tgl_mulai', '<=', now())
                              ->where('tgl_selesai', '>=', now())
                              ->get();
        $wilayah = Wilayah::all();
        
        return view('form', compact('jurusan', 'gelombang', 'wilayah', 'existingPendaftar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gelombang_id' => 'required|exists:gelombang,id',
            'jurusan_id' => 'required|exists:jurusan,id',
            'wilayah_id' => 'required|exists:wilayah,id',
            'nisn' => 'required|string|max:20',
            'nama' => 'required|string|max:120',
            'jk' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required|string|max:20',
            'alamat' => 'required|string',
            'hp' => 'required|string|max:20',
            'bb' => 'required|numeric|min:0',
            'tb' => 'required|numeric|min:0',
            'nama_ayah' => 'required|string|max:120',
            'pekerjaan_ayah' => 'required|string|max:100',
            'penghasilan_ayah' => 'required|string|max:100',
            'hp_ayah' => 'required|string|max:20',
            'nama_ibu' => 'required|string|max:120',
            'pekerjaan_ibu' => 'required|string|max:100',
            'penghasilan_ibu' => 'required|string|max:100',
            'hp_ibu' => 'required|string|max:20',
            'npsn' => 'required|string|max:20',
            'nama_sekolah' => 'required|string|max:150',
            'kabupaten_sekolah' => 'required|string|max:100',
            'nilai_rata' => 'required|numeric|min:0|max:100',
            'ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'ktp_ortu' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'kartu_keluarga' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'akta_kelahiran' => 'required|file|mimes:pdf,jpg,jpeg,png'
        ]);

        DB::beginTransaction();
        try {
            // Cek apakah sudah ada pendaftar (untuk perbaikan)
            $existingPendaftar = Pendaftar::where('user_id', auth()->id())->first();
            
            if ($existingPendaftar) {
                // Update data pendaftar yang sudah ada
                $existingPendaftar->update([
                    'gelombang_id' => $request->gelombang_id,
                    'jurusan_id' => $request->jurusan_id,
                    'wilayah_id' => $request->wilayah_id,
                    'status' => 'SUBMIT',
                    'catatan_verifikasi' => null
                ]);
                $pendaftar = $existingPendaftar;
                $noPendaftaran = $pendaftar->no_pendaftaran;
            } else {
                // Generate nomor pendaftaran untuk pendaftar baru
                $noPendaftaran = 'PPDB' . date('Y') . str_pad(Pendaftar::count() + 1, 4, '0', STR_PAD_LEFT);
                
                // Buat data pendaftar baru
                $pendaftar = Pendaftar::create([
                    'user_id' => auth()->id(),
                    'no_pendaftaran' => $noPendaftaran,
                    'gelombang_id' => $request->gelombang_id,
                    'jurusan_id' => $request->jurusan_id,
                    'wilayah_id' => $request->wilayah_id,
                    'status' => 'SUBMIT'
                ]);
            }

            // Update atau buat data siswa
            PendaftarDataSiswa::updateOrCreate(
                ['pendaftar_id' => $pendaftar->id],
                [
                    'nisn' => $request->nisn,
                    'nama' => $request->nama,
                    'jk' => $request->jk,
                    'tempat_lahir' => $request->tempat_lahir,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'agama' => $request->agama,
                    'alamat' => $request->alamat,
                    'hp' => $request->hp,
                    'bb' => $request->bb,
                    'tb' => $request->tb
                ]
            );

            // Update atau buat data orang tua
            PendaftarDataOrtu::updateOrCreate(
                ['pendaftar_id' => $pendaftar->id],
                [
                    'nama_ayah' => $request->nama_ayah,
                    'pekerjaan_ayah' => $request->pekerjaan_ayah,
                    'penghasilan_ayah' => $request->penghasilan_ayah,
                    'hp_ayah' => $request->hp_ayah,
                    'nama_ibu' => $request->nama_ibu,
                    'pekerjaan_ibu' => $request->pekerjaan_ibu,
                    'penghasilan_ibu' => $request->penghasilan_ibu,
                    'hp_ibu' => $request->hp_ibu
                ]
            );

            // Update atau buat data asal sekolah
            PendaftarAsalSekolah::updateOrCreate(
                ['pendaftar_id' => $pendaftar->id],
                [
                    'npsn' => $request->npsn,
                    'nama_sekolah' => $request->nama_sekolah,
                    'kabupaten' => $request->kabupaten_sekolah,
                    'nilai_rata' => $request->nilai_rata
                ]
            );

            // Upload dan simpan berkas
            $berkas = [
                'ijazah' => ['jenis' => 'IJAZAH', 'nama' => 'Fotokopi Ijazah SMP/MTs'],
                'ktp_ortu' => ['jenis' => 'LAINNYA', 'nama' => 'Fotokopi KTP Orang Tua'],
                'kartu_keluarga' => ['jenis' => 'KK', 'nama' => 'Fotokopi Kartu Keluarga'],
                'akta_kelahiran' => ['jenis' => 'AKTA', 'nama' => 'Fotokopi Akta Kelahiran']
            ];

            foreach ($berkas as $field => $data) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = $noPendaftaran . '_' . $field . '.' . $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $file->move(public_path('uploads/berkas'), $filename);
                    
                    // Update atau buat berkas baru
                    PendaftarBerkas::updateOrCreate(
                        [
                            'pendaftar_id' => $pendaftar->id,
                            'jenis' => $data['jenis']
                        ],
                        [
                            'nama_file' => $filename,
                            'url' => 'uploads/berkas/' . $filename,
                            'ukuran_kb' => round($fileSize / 1024),
                            'valid' => 0,
                            'catatan' => ''
                        ]
                    );
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Pendaftaran berhasil! Nomor pendaftaran Anda: ' . $noPendaftaran);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Form submission error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }
}
