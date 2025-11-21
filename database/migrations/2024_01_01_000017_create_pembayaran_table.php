<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftar_id')->constrained('pendaftar');
            $table->decimal('nominal', 12, 2);
            $table->string('metode_pembayaran', 50);
            $table->string('bukti_bayar', 255)->nullable();
            $table->enum('status_pembayaran', ['PENDING', 'TERBAYAR', 'PERBAIKAN']);
            $table->text('catatan_keuangan')->nullable();
            $table->foreignId('user_verifikasi_keuangan')->nullable()->constrained('pengguna');
            $table->dateTime('tgl_verifikasi_keuangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};