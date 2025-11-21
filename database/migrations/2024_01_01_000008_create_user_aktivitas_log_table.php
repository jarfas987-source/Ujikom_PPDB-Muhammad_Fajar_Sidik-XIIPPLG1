<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_aktivitas_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('pengguna');
            $table->integer('aksi');
            $table->string('keterangan', 100);
            $table->string('detail', 100);
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->boolean('valid')->default(true);
            $table->string('catatan', 45)->nullable();
            $table->dateTime('waktu');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_aktivitas_log');
    }
};