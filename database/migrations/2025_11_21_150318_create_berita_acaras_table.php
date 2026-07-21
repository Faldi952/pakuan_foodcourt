<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('berita_acaras', function (Blueprint $table) {
            $table->id();
            $table->string('no_berita_acara')->unique();
            $table->string('nama_tenant');
            $table->string('kode_tenant');
            $table->string('jenis_berita_acara');
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->enum('status_admin', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_mo', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_gm', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->text('catatan_mo')->nullable();
            $table->text('catatan_gm')->nullable();
            $table->boolean('final_status')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('berita_acaras');
    }
};
