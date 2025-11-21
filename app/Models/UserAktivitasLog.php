<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAktivitasLog extends Model
{
    protected $table = 'user_aktivitas_log';
    
    protected $fillable = [
        'user_id',
        'aksi',
        'keterangan',
        'detail',
        'waktu'
    ];

    protected $casts = [
        'waktu' => 'datetime'
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'user_id');
    }

    public static function catat($aksi, $keterangan, $detail = '')
    {
        // Hanya catat log untuk petugas (bukan pendaftar)
        if (auth()->check() && auth()->user()->role !== 'pendaftar') {
            self::create([
                'user_id' => auth()->id(),
                'aksi' => $aksi,
                'keterangan' => $keterangan,
                'detail' => $detail,
                'waktu' => now()
            ]);
        }
    }
}
