<?php

namespace App\Http\Controllers;

use App\Models\UserAktivitasLog;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = UserAktivitasLog::with('pengguna')
            ->orderBy('waktu', 'desc');

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->whereHas('pengguna', function($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('waktu', $request->tanggal);
        }

        $logs = $query->paginate(50);

        return view('admin.log_aktivitas', compact('logs'));
    }
}
