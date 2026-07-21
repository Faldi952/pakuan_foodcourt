<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan')->unique(); // Otomatis
            $table->date('tanggal_rusak');
            $table->string('nama_kerusakan');
            $table->string('lokasi_kerusakan');
            $table->string('foto_sebelum_path')->nullable();
            $table->text('solusi')->nullable();
            $table->string('foto_setelah_path')->nullable();
            $table->date('tanggal_pengerjaan')->nullable();
            $table->enum('status_proses', ['belum_dikerjakan', 'proses', 'sudah_dikerjakan'])->default('belum_dikerjakan');
            $table->text('keterangan')->nullable();
            $table->integer('lama_pengerjaan_hari')->nullable(); // Otomatis dihitung
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};
