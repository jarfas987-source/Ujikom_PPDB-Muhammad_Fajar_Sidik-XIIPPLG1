<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';
    
    protected $fillable = [
        'user_id',
        'no_pendaftaran',
        'gelombang_id',
        'jurusan_id',
        'wilayah_id',
        'status',
        'user_verifikasi_adm',
        'tgl_verifikasi_adm',
        'user_verifikasi_keuangan',
        'tgl_verifikasi_keuangan',
        'catatan_verifikasi',
        'latitude',
        'longitude'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($pendaftar) {
            $pendaftar->dataSiswa()->delete();
            $pendaftar->dataOrtu()->delete();
            $pendaftar->asalSekolah()->delete();
            $pendaftar->berkas()->delete();
            $pendaftar->pembayaran()->delete();
        });
    }

    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'user_id');
    }

    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function dataSiswa()
    {
        return $this->hasOne(PendaftarDataSiswa::class);
    }

    public function dataOrtu()
    {
        return $this->hasOne(PendaftarDataOrtu::class);
    }

    public function asalSekolah()
    {
        return $this->hasOne(PendaftarAsalSekolah::class);
    }

    public function berkas()
    {
        return $this->hasMany(PendaftarBerkas::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }
}