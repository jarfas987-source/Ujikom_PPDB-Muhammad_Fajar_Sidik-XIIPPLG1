<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        $pendaftar = Pendaftar::with(['gelombang', 'jurusan', 'dataSiswa'])
                             ->where('user_id', auth()->id())
                             ->first();
        
        return view('status', compact('pendaftar'));
    }
    

}