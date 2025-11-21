<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    
    protected $fillable = [
        'pendaftar_id',
        'nominal',
        'metode_pembayaran',
        'bukti_bayar',
        'status_pembayaran',
        'catatan_keuangan',
        'user_verifikasi_keuangan',
        'tgl_verifikasi_keuangan'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(Pengguna::class, 'user_verifikasi_keuangan');
    }
}