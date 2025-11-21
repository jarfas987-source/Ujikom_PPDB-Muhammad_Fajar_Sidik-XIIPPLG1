<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftarDataSiswa extends Model
{
    protected $table = 'pendaftar_data_siswa';
    
    protected $fillable = [
        'pendaftar_id',
        'nisn',
        'nama',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'hp',
        'bb',
        'tb'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'bb' => 'decimal:2',
        'tb' => 'decimal:2'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class);
    }
}