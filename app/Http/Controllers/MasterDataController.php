<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::orderBy('created_at', 'desc')->get();
        $gelombang = Gelombang::orderBy('created_at', 'desc')->get();
        $wilayah = Wilayah::orderBy('created_at', 'desc')->get();
        
        return view('admin.master_data', compact('jurusan', 'gelombang', 'wilayah'));
    }

    public function storeJurusan(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:jurusan,kode',
            'nama' => 'required|string|max:100',
            'kuota' => 'required|integer|min:1'
        ]);

        Jurusan::create($request->all());
        return redirect()->back()->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function storeGelombang(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'tahun' => 'required|integer|min:2020',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
            'biaya_daftar' => 'required|numeric|min:0'
        ]);

        Gelombang::create($request->all());
        return redirect()->back()->with('success', 'Gelombang berhasil ditambahkan.');
    }

    public function storeWilayah(Request $request)
    {
        $request->validate([
            'provinsi' => 'required|string|max:100',
            'kabupaten' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100'
        ]);

        Wilayah::create($request->all());
        return redirect()->back()->with('success', 'Wilayah berhasil ditambahkan.');
    }

    public function deleteJurusan($id)
    {
        Jurusan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Jurusan berhasil dihapus.');
    }

    public function deleteGelombang($id)
    {
        Gelombang::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Gelombang berhasil dihapus.');
    }

    public function deleteWilayah($id)
    {
        Wilayah::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Wilayah berhasil dihapus.');
    }

    public function updateJurusan(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|string|max:10|unique:jurusan,kode,' . $id,
            'nama' => 'required|string|max:100',
            'kuota' => 'required|integer|min:1'
        ]);

        Jurusan::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Jurusan berhasil diupdate.');
    }

    public function updateGelombang(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'tahun' => 'required|integer|min:2020',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
            'biaya_daftar' => 'required|numeric|min:0'
        ]);

        Gelombang::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Gelombang berhasil diupdate.');
    }

    public function updateWilayah(Request $request, $id)
    {
        $request->validate([
            'provinsi' => 'required|string|max:100',
            'kabupaten' => 'required|string|max:100',
            'kecamatan' => 'required|string|max:100'
        ]);

        Wilayah::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Wilayah berhasil diupdate.');
    }
}