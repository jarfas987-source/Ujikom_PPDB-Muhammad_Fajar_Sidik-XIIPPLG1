<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pengguna')->onDelete('cascade');
            $table->string('no_pendaftaran', 20)->unique();
            $table->foreignId('gelombang_id')->constrained('gelombang');
            $table->foreignId('jurusan_id')->constrained('jurusan');
            $table->foreignId('wilayah_id')->constrained('wilayah');
            $table->enum('status', ['SUBMIT', 'DITERIMA', 'DITOLAK', 'PERBAIKAN', 'ADM_PASS', 'ADM_REJECT', 'PAID', 'SELESAI', 'PERBAIKAN BAYAR']);
            $table->foreignId('user_verifikasi_adm')->nullable()->constrained('pengguna');
            $table->dateTime('tgl_verifikasi_adm')->nullable();
            $table->foreignId('user_verifikasi_keuangan')->nullable()->constrained('pengguna');
            $table->dateTime('tgl_verifikasi_keuangan')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pendaftar');
    }
};